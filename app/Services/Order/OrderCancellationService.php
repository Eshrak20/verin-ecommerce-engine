<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Services\Coupons\CouponRedemptionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCancellationService
{
    public function __construct(
        private OrderStatusService $orderStatusService,
        private OrderReservationService $orderReservationService,
        private CouponRedemptionService $couponRedemptionService,
    ) {}

    /**
     * Determine whether the customer can cancel this order.
     */
    public function getCancellationEligibility(Order $order): array
    {
        $cancellationMinutes = max(
            0,
            (int) config('commerce.customer_order_cancellation_minutes', 30)
        );

        $deadline = $order->created_at
            ->copy()
            ->addMinutes($cancellationMinutes);

        $reason = null;

        if ($order->status === OrderStatus::CANCELLED) {
            $reason = 'This order has already been cancelled.';
        } elseif ($order->payment_method !== PaymentMethod::COD) {
            $reason = 'Only cash-on-delivery orders can be cancelled.';
        } elseif ($order->payment_status !== PaymentStatus::UNPAID) {
            $reason = 'This order cannot be cancelled because its payment status does not permit cancellation.';
        } elseif (! in_array($order->status, [
            OrderStatus::PENDING,
            OrderStatus::CONFIRMED,
            OrderStatus::PROCESSING,
        ], true)) {
            $reason = 'This order can no longer be cancelled online.';
        } elseif (now()->greaterThanOrEqualTo($deadline)) {
            $reason = "The {$cancellationMinutes}-minute cancellation window has expired.";
        }

        if ($reason === null) {
            $hasBeenHandedOver = $order->latestShipment()
                ->whereIn('status', [
                    'picked_up',
                    'in_transit',
                    'delivered',
                ])
                ->exists();

            if ($hasBeenHandedOver) {
                $reason = 'This order has already been handed over to the delivery company.';
            }
        }

        return [
            'eligible' => $reason === null,
            'deadline' => $deadline->toISOString(),
            'reason' => $reason,
        ];
    }

    /**
     * Cancel an order on behalf of its authenticated customer.
     */
    public function cancelByCustomer(int $orderId, int $userId): Order
    {
        return DB::transaction(function () use ($orderId, $userId) {
            $order = Order::query()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->findOrFail($orderId);

            // Make retries safe when the order is already cancelled.
            if ($order->status === OrderStatus::CANCELLED) {
                return $order;
            }

            $eligibility = $this->getCancellationEligibility($order);

            if (! $eligibility['eligible']) {
                throw ValidationException::withMessages([
                    'order' => $eligibility['reason'],
                ]);
            }

            // Release reserved stock before changing the order status.
            $this->orderReservationService->releaseForOrder($order);
            $this->couponRedemptionService->release($order);

            $cancelled = $this->orderStatusService->changeStatus(
                orderId: $order->id,
                newStatus: OrderStatus::CANCELLED,
                changedBy: $userId,
                source: 'customer',
                note: 'Customer cancelled the order within the allowed cancellation window.',
            );

            $cancelled->forceFill([
                'cancellation_reason' => 'Customer cancelled within the allowed cancellation window.',
            ])->save();

            return $cancelled;
        }, 3);
    }

    public function cancelByAdmin(Order $order, int $userId, string $reason): Order
    {
        if ($order->status === OrderStatus::CANCELLED) {
            return $order;
        }

        if (in_array($order->status, [
            OrderStatus::SHIPPED,
            OrderStatus::DELIVERED,
            OrderStatus::RETURNED,
            OrderStatus::REFUNDED,
        ], true)) {
            throw ValidationException::withMessages([
                'reason' => 'This order cannot be cancelled after shipment.',
            ]);
        }

        return DB::transaction(function () use ($order, $userId, $reason): Order {
            $this->orderReservationService->releaseForOrder($order);
            $this->couponRedemptionService->release($order);

            $cancelled = $this->orderStatusService->changeStatus(
                orderId: $order->id,
                newStatus: OrderStatus::CANCELLED,
                changedBy: $userId,
                source: 'admin',
                note: $reason,
            );

            $cancelled->forceFill(['cancellation_reason' => $reason])->save();

            return $cancelled->refresh();
        }, 3);
    }
}
