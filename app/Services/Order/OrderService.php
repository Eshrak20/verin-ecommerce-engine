<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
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

        $this->validateCheckoutData($data);

        $paymentMethod = $data['payment_method'];

        if (is_string($paymentMethod)) {
            $paymentMethod = PaymentMethod::tryFrom($paymentMethod);
        }

        if (! $paymentMethod instanceof PaymentMethod) {
            throw ValidationException::withMessages([
                'payment_method' => 'The selected payment method is invalid.',
            ]);
        }

        $deliveryArea = $data['delivery_area'];

        // IDs of the cart items selected by the customer.
        $selectedCartItemIds = $data['cart_item_ids'];

        return DB::transaction(function () use (
            $data,
            $userId,
            $paymentMethod,
            $deliveryArea,
            $discountAmount,
            $selectedCartItemIds,
        ): Order {

            // 1. Prepare only selected cart items.
            $checkout = $this->checkoutCartService->prepare(
                userId: $userId,
                cartItemIds: $selectedCartItemIds,
            );

            // 2. Calculate delivery charge using selected products only.
            $shippingCharge = $this->deliveryChargeService->calculate(
                products: $checkout['products'],
                deliveryArea: $deliveryArea,
            );

            // 3. Calculate final order totals.
            $pricing = $this->orderPricingService->calculate(
                subtotal: $checkout['subtotal'],
                discountAmount: $discountAmount,
                shippingCharge: $shippingCharge,
            );

            $paymentStatus = $paymentMethod === PaymentMethod::COD
                ? PaymentStatus::UNPAID
                : PaymentStatus::PENDING;

            // 4. Create the order.
            $order = Order::query()->create([
                'order_number' => 'ORD-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(10)),

                'user_id' => $userId,
                'customer_name' => trim($data['customer_name']),
                'customer_phone' => trim($data['customer_phone']),
                'customer_email' => $data['customer_email'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'delivery_area' => $deliveryArea,

                'status' => OrderStatus::PENDING,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,

                'subtotal' => $pricing['subtotal'],
                'discount_amount' => $pricing['discount_amount'],
                'shipping_charge' => $pricing['shipping_charge'],
                'tax_amount' => $pricing['tax_amount'],
                'total_amount' => $pricing['total_amount'],
                'currency' => 'BDT',

                'customer_note' => $data['customer_note'] ?? null,
            ]);

            // 5. Create order item snapshots.
            $this->orderItemService->createItems(
                order: $order,
                preparedItems: $checkout['items'],
            );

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
            );

            $this->orderPaymentService->recordInitialStatus(
                order: $order,
                userId: $userId,
            );

            // 8. Remove only successfully ordered cart items.
            $checkout['cart']->items()
                ->whereIn('id', $selectedCartItemIds)
                ->delete();

            return $order->load([
                'items',
                'payments',
                'statusHistories',
            ]);

        }, 3);
    }

    /**
     * Validate checkout data.
     */
    private function validateCheckoutData(array $data): void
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
