<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\Coupons\CouponRedemptionService;
use App\Services\Coupons\CouponValidationService;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Notification\PushNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private CheckoutCartService $checkoutCartService,
        private DeliveryChargeService $deliveryChargeService,
        private OrderPricingService $orderPricingService,
        private OrderItemService $orderItemService,
        private InventoryReservationService $inventoryReservationService,
        private OrderPaymentService $orderPaymentService,
        private CouponValidationService $couponValidationService,
        private CouponRedemptionService $couponRedemptionService,
        private IntegrationSettingsService $integrationSettings,
        private OrderAutomationService $automation,
    ) {}

    /**
     * Create an order using only the selected cart items.
     */
    public function createFromCheckout(
        array $data,
        ?int $userId = null,
        float $discountAmount = 0,
    ): Order {
        if (! $userId) {
            throw ValidationException::withMessages([
                'user' => 'An authenticated user is required to checkout.',
            ]);
        }

        return $this->createOrder($data, $userId, $discountAmount);
    }

    public function createFromGuestCheckout(array $data): Order
    {
        Validator::make($data, [
            'items' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'items.*' => ['required', 'array:variant_id,quantity'],
            'items.*.variant_id' => ['required', 'integer', 'min:1', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'coupon_code' => ['prohibited'],
        ])->validate();

        return $this->createOrder($data, null);
    }

    private function createOrder(array $data, ?int $userId, float $discountAmount = 0): Order
    {
        $this->validateCheckoutData($data, isGuest: $userId === null);

        $paymentMethod = $data['payment_method'] ?? null;

        if (is_string($paymentMethod)) {
            $paymentMethod = PaymentMethod::tryFrom($paymentMethod);
        }

        if (! $paymentMethod instanceof PaymentMethod) {
            throw ValidationException::withMessages([
                'payment_method' => 'The selected payment method is invalid.',
            ]);
        }

        $enabled = match ($paymentMethod) {
            PaymentMethod::COD => true,
            PaymentMethod::SSLCOMMERZ => $this->integrationSettings->sslcommerzEnabled(),
            PaymentMethod::Manual => $this->integrationSettings->manualPaymentEnabled(),
        };

        if (! $enabled) {
            throw ValidationException::withMessages([
                'payment_method' => 'The selected payment method is currently disabled.',
            ]);
        }

        $manualPayment = $paymentMethod === PaymentMethod::Manual
            ? $this->orderPaymentService->validateManualPayment($data)
            : null;

        $deliveryArea = $data['delivery_area'];

        // IDs of the cart items selected by the customer.
        $selectedCartItemIds = $data['cart_item_ids'] ?? [];

        return DB::transaction(function () use (
            $data,
            $userId,
            $paymentMethod,
            $deliveryArea,
            $discountAmount,
            $selectedCartItemIds,
            $manualPayment,
        ): Order {

            // 1. Prepare only selected cart items.
            $checkout = $userId === null
                ? $this->checkoutCartService->prepareGuest($data['items'])
                : $this->checkoutCartService->prepare($userId, $selectedCartItemIds);

            $couponQuote = null;
            if ($userId !== null && filled($data['coupon_code'] ?? null)) {
                $couponQuote = $this->couponValidationService->validateForUser(
                    code: (string) $data['coupon_code'],
                    userId: $userId,
                    items: array_map(
                        fn (array $item): array => [
                            'variant_id' => $item['variant']->id,
                            'quantity' => $item['quantity'],
                        ],
                        $checkout['items'],
                    ),
                );
            }

            // 2. Calculate delivery charge using selected products only.
            $shippingCharge = $this->deliveryChargeService->calculate(
                products: $checkout['products'],
                deliveryArea: $deliveryArea,
            );

            // 3. Calculate final order totals.
            $pricing = $this->orderPricingService->calculate(
                subtotal: $checkout['subtotal'],
                discountAmount: $couponQuote !== null
                    ? (float) $couponQuote['coupon_discount']
                    : $discountAmount,
                shippingCharge: $shippingCharge,
            );

            $paymentStatus = $paymentMethod === PaymentMethod::COD
                ? PaymentStatus::UNPAID
                : PaymentStatus::PENDING;

            // Keep guest contact and address data on the order only.
            $customerId = $userId;
            if ($customerId === null) {
                $guest = new User;
                $guest->forceFill([
                    'name' => 'Guest',
                    'email' => 'guest-'.Str::uuid().'@guest.invalid',
                    'password' => Str::random(64),
                    'is_active' => false,
                    'is_guest' => true,
                ])->save();

                $customerId = $guest->id;
            }

            // 4. Create the order.
            $order = Order::query()->create([
                'order_number' => 'ORD-'
                    .now()->format('Ymd')
                    .'-'
                    .Str::upper(Str::random(10)),

                'user_id' => $customerId,
                'customer_name' => trim($data['customer_name']),
                'customer_phone' => trim($data['customer_phone']),
                'customer_email' => $data['customer_email'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'delivery_area' => $deliveryArea,

                'status' => OrderStatus::PENDING,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'fraud_check_mode' => $this->automation->fraudCheckModeForNewOrder(),
                'courier_booking_mode' => $this->automation->courierBookingModeForNewOrder(),

                'subtotal' => $pricing['subtotal'],
                'discount_amount' => $pricing['discount_amount'],
                'shipping_charge' => $pricing['shipping_charge'],
                'tax_amount' => $pricing['tax_amount'],
                'total_amount' => $pricing['total_amount'],
                'currency' => 'BDT',

                'customer_note' => $data['customer_note'] ?? null,
                'coupon_id' => $couponQuote['coupon']['id'] ?? null,
                'coupon_code' => $couponQuote['coupon']['code'] ?? null,
            ]);

            $discounts = [];
            foreach ($couponQuote['lines'] ?? [] as $line) {
                $discounts[(int) $line['variant_id']] = (float) $line['coupon_discount'];
            }

            // 5. Create order item snapshots.
            $this->orderItemService->createItems(
                order: $order,
                preparedItems: $checkout['items'],
                discounts: $discounts,
            );

            if ($couponQuote !== null) {
                $this->couponRedemptionService->reserve(
                    order: $order,
                    couponId: (int) $couponQuote['coupon']['id'],
                    discount: (float) $couponQuote['coupon_discount'],
                    applyImmediately: $paymentMethod === PaymentMethod::COD,
                );
            }

            // 6. Reserve inventory for selected items only.
            $this->inventoryReservationService->reserve(
                order: $order,
                preparedItems: $checkout['items'],
                paymentMethod: $paymentMethod,
            );

            // 7. Create payment and initial status history.
            $this->orderPaymentService->createPayment(
                order: $order,
                paymentMethod: $paymentMethod,
                paymentStatus: $paymentStatus,
                manualPayment: $manualPayment,
            );

            $this->orderPaymentService->recordInitialStatus(
                order: $order,
                userId: $customerId,
            );

            // 8. Remove only successfully ordered cart items.
            if ($userId !== null) {
                $checkout['cart']->items()
                    ->whereIn('id', $selectedCartItemIds)
                    ->delete();
            }

            $order = $order->load([
                'items',
                'payments',
                'statusHistories',
            ]);

            DB::afterCommit(function () use ($order): void {
                app(OrderNotificationService::class)->sendOrderRequestNotifications($order);
                app(OrderAutomationService::class)->scheduleFraudCheck($order);
                app(PushNotificationService::class)->orderPlaced($order);
            });

            return $order;

        }, 3);
    }

    /**
     * Validate checkout data.
     */
    private function validateCheckoutData(array $data, bool $isGuest): void
    {
        if (
            ! is_string($data['customer_name'] ?? null)
            || trim($data['customer_name']) === ''
        ) {
            throw ValidationException::withMessages([
                'customer_name' => 'Customer name is required.',
            ]);
        }

        if (
            ! is_string($data['customer_phone'] ?? null)
            || trim($data['customer_phone']) === ''
        ) {
            throw ValidationException::withMessages([
                'customer_phone' => 'Customer phone is required.',
            ]);
        }

        if (! is_array($data['shipping_address'] ?? null)) {
            throw ValidationException::withMessages([
                'shipping_address' => 'A valid shipping address is required.',
            ]);
        }

        if (! in_array(
            $data['delivery_area'] ?? null,
            ['inside_dhaka', 'outside_dhaka'],
            true,
        )) {
            throw ValidationException::withMessages([
                'delivery_area' => 'The selected delivery area is invalid.',
            ]);
        }

        if ($isGuest) {
            return;
        }

        // Validate selected cart items.
        $cartItemIds = $data['cart_item_ids'] ?? null;

        if (
            ! is_array($cartItemIds)
            || empty($cartItemIds)
        ) {
            throw ValidationException::withMessages([
                'cart_item_ids' => 'Please select at least one cart item.',
            ]);
        }

        foreach ($cartItemIds as $id) {
            if (! is_int($id) || $id < 1) {
                throw ValidationException::withMessages([
                    'cart_item_ids' => 'Invalid selected cart item IDs.',
                ]);
            }
        }

        if (count($cartItemIds) !== count(array_unique($cartItemIds))) {
            throw ValidationException::withMessages([
                'cart_item_ids' => 'Duplicate cart item IDs are not allowed.',
            ]);
        }
    }
}
