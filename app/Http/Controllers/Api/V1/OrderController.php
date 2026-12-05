<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Order\OrderCancellationService;
use App\Services\Order\OrderService;
use App\Services\Payment\SslcommerzPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
    ) {}

    public function paymentMethods(IntegrationSettingsService $settings): JsonResponse
    {
        return $this->response(
            success: true,
            message: 'Checkout payment methods retrieved successfully.',
            data: [
                'cod' => ['enabled' => true],
                'sslcommerz' => ['enabled' => $settings->sslcommerzEnabled()],
                'manual' => [
                    'enabled' => $settings->manualPaymentEnabled(),
                    'providers' => IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS,
                ],
            ],
        );
    }

    /**
     * Create a new order.
     */
    public function store(
        Request $request,
        SslcommerzPaymentService $paymentService,
        IntegrationSettingsService $settings,
    ): JsonResponse {

        return $this->placeOrder(
            $request,
            $paymentService,
            $settings,
            (int) $request->user('sanctum')->getAuthIdentifier(),
        );
    }

    public function storeGuest(
        Request $request,
        SslcommerzPaymentService $paymentService,
        IntegrationSettingsService $settings,
    ): JsonResponse {
        return $this->placeOrder($request, $paymentService, $settings, null);
    }

    private function placeOrder(
        Request $request,
        SslcommerzPaymentService $paymentService,
        IntegrationSettingsService $settings,
        ?int $userId,
    ): JsonResponse {
        $isGuest = $userId === null;
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],

            'customer_email' => [
                'required_if:payment_method,sslcommerz',
                'nullable',
                'email',
                'max:255',
            ],

            'customer_phone' => ['required', 'string', 'max:30'],

            'shipping_address' => ['required', $isGuest ? 'array:address,city,district' : 'array'],
            'shipping_address.address' => ['required', 'string'],
            'shipping_address.city' => ['required', 'string'],
            'shipping_address.district' => ['required', 'string'],

            'delivery_area' => [
                'required',
                'string',
                'in:inside_dhaka,outside_dhaka',
            ],

            'payment_method' => [
                'required',
                'string',
                Rule::enum(PaymentMethod::class),
            ],

            'payment_provider' => ['prohibited_unless:payment_method,manual', 'nullable', 'string'],
            'transaction_id' => ['prohibited_unless:payment_method,manual', 'nullable', 'string'],

            'customer_note' => ['nullable', 'string', 'max:2000'],
            ...($isGuest ? [
                'coupon_code' => ['prohibited'],
                'cart_item_ids' => ['prohibited'],
                'items' => ['required', 'array'],
            ] : [
                'coupon_code' => ['nullable', 'string', 'max:64'],
                'cart_item_ids' => ['required', 'array', 'list', 'min:1'],
                'cart_item_ids.*' => ['required', 'integer', 'distinct'],
            ]),
        ]);

        $order = $isGuest
            ? $this->orderService->createFromGuestCheckout($validated)
            : $this->orderService->createFromCheckout($validated, $userId);

        $order->load([
            'items',
            'latestPayment',
            'statusHistories',
        ]);

        $payment = $order->latestPayment;

        if (! $payment) {
            throw new RuntimeException(
                'The order payment record could not be found.'
            );
        }

        // Initiate SSLCOMMERZ payment.
        if ($order->payment_method === PaymentMethod::SSLCOMMERZ) {
            $paymentService->initiate(
                payment: $payment,
                settings: $settings,
            );

            // Reload persisted checkout URL.
            $payment->refresh();

            $order->setRelation('latestPayment', $payment);
        }

        return $this->response(
            success: true,
            message: 'Order created successfully.',
            code: 201,
            data: $this->formatOrderDetails($order),
        );
    }

    /**
     * Get the authenticated customer's orders.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = (int) $request->user('sanctum')->getAuthIdentifier();

        $orders = Order::query()
            ->where('user_id', $userId)
            ->select([
                'id',
                'order_number',
                'status',
                'payment_method',
                'payment_status',
                'total_amount',
                'currency',
                'created_at',
            ])
            ->with([
                'items:id,order_id,product_name,variant_name,quantity,unit_price,line_total',
                'latestPayment',
            ])
            ->withCount('items')
            ->latest('id')
            ->paginate(10)
            ->through(function (Order $order): array {
                return [
                    ...$this->formatOrderSummary($order),

                    'items_count' => $order->items_count,

                    'total_quantity' => (float) $order->items->sum(
                        fn ($item) => (float) $item->quantity
                    ),

                    'items' => $order->items
                        ->map(fn ($item) => $this->formatOrderItem($item))
                        ->values()
                        ->all(),

                    'payment_redirect_url' => $this->getPaymentRedirectUrl($order),
                ];
            });

        return $this->response(
            success: true,
            message: 'Orders retrieved successfully.',
            data: [
                'orders' => $orders->items(),

                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'last_page' => $orders->lastPage(),
                    'has_more_pages' => $orders->hasMorePages(),
                ],
            ],
        );
    }

    /**
     * Get a single order belonging to the authenticated customer.
     */
    public function show(
        Request $request,
        int $order,
        OrderCancellationService $cancellationService,
    ): JsonResponse {

        $userId = (int) $request->user('sanctum')->getAuthIdentifier();

        $orderDetails = Order::query()
            ->where('user_id', $userId)
            ->with([
                'items',
                'latestPayment',
                'statusHistories',
            ])
            ->findOrFail($order);

        $cancellation = $cancellationService
            ->getCancellationEligibility($orderDetails);

        return $this->response(
            success: true,
            message: 'Order details retrieved successfully.',
            data: $this->formatOrderDetails(
                $orderDetails,
                $cancellation,
            ),
        );
    }

    /**
     * Cancel an order belonging to the authenticated customer.
     */
    public function cancel(
        Request $request,
        int $order,
        OrderCancellationService $cancellationService,
    ): JsonResponse {

        $cancelledOrder = $cancellationService->cancelByCustomer(
            orderId: $order,
            userId: (int) $request->user('sanctum')->getAuthIdentifier(),
        );

        return $this->response(
            success: true,
            message: 'Order cancelled successfully.',
            code: 200,
            data: [
                ...$this->formatOrderSummary($cancelledOrder),
                'cancelled_at' => $cancelledOrder->cancelled_at,
            ],
        );
    }

    /**
     * Format the common order summary.
     */
    private function formatOrderSummary(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'total_amount' => (float) $order->total_amount,
            'currency' => $order->currency,
            'created_at' => $order->created_at,
        ];
    }

    /**
     * Format complete order details.
     */
    private function formatOrderDetails(
        Order $order,
        ?array $cancellation = null,
    ): array {

        $data = [
            ...$this->formatOrderSummary($order),

            'customer' => [
                'name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],

            'shipping_address' => $order->shipping_address,

            'pricing' => [
                'subtotal' => (float) $order->subtotal,
                'discount_amount' => (float) $order->discount_amount,
                'shipping_charge' => (float) $order->shipping_charge,
                'tax_amount' => (float) $order->tax_amount,
                'total_amount' => (float) $order->total_amount,
                'currency' => $order->currency,
            ],

            'coupon' => $order->coupon_id === null ? null : [
                'id' => $order->coupon_id,
                'code' => $order->coupon_code,
                'discount_amount' => (float) $order->discount_amount,
            ],

            'items' => $order->items
                ->map(fn ($item) => $this->formatOrderItem($item, true))
                ->values()
                ->all(),

            'payment' => $this->formatPayment($order->latestPayment),

            // Include checkout URL for pending SSLCOMMERZ payments.
            'payment_redirect_url' => $this->getPaymentRedirectUrl($order),

            'customer_note' => $order->customer_note,

            'status_history' => $order->statusHistories
                ->map(fn ($history) => [
                    'old_status' => $history->old_status,
                    'new_status' => $history->new_status,
                    'source' => $history->source,
                    'note' => $history->note,
                    'created_at' => $history->created_at,
                ])
                ->values()
                ->all(),
        ];

        if ($cancellation !== null) {
            $data['cancellation'] = $cancellation;
        }

        return $data;
    }

    /**
     * Get checkout URL for a pending SSLCOMMERZ payment.
     */
    private function getPaymentRedirectUrl(Order $order): ?string
    {
        $payment = $order->latestPayment;

        if (! $payment) {
            return null;
        }

        $paymentMethod = $payment->payment_method;
        $paymentStatus = $payment->status;

        if ($paymentMethod instanceof PaymentMethod) {
            $paymentMethod = $paymentMethod->value;
        }

        if ($paymentStatus instanceof PaymentStatus) {
            $paymentStatus = $paymentStatus->value;
        }

        if (
            $paymentMethod !== PaymentMethod::SSLCOMMERZ->value ||
            $paymentStatus !== PaymentStatus::PENDING->value
        ) {
            return null;
        }

        return $payment->checkout_url;
    }

    /**
     * Format an order item.
     */
    private function formatOrderItem(
        mixed $item,
        bool $includeIdentifiers = false,
    ): array {

        $data = [
            'product_name' => $item->product_name,
            'variant_name' => $item->variant_name,
            'quantity' => (float) $item->quantity,
            'unit_price' => (float) $item->unit_price,
            'line_total' => (float) $item->line_total,
        ];

        if ($includeIdentifiers) {
            $data = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                ...$data,
                'sku' => $item->sku,
                'discount_amount' => (float) $item->discount_amount,
            ];
        }

        return $data;
    }

    /**
     * Format the latest payment without exposing gateway internals.
     */
    private function formatPayment(?Payment $payment): ?array
    {
        if (! $payment) {
            return null;
        }

        return [
            'id' => $payment->id,
            'method' => $payment->payment_method,
            'status' => $payment->status,
            'amount' => (float) $payment->amount,
            'currency' => $payment->currency,
            'transaction_id' => $payment->transaction_id,
            'payment_provider' => $payment->payment_method === PaymentMethod::Manual ? $payment->gateway : null,
        ];
    }
}
