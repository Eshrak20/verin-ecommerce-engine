<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\Delivery\CourierShipmentService;
use App\Services\Notification\PushNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    /**
     * Update an order's status and record the change.
     */
    public function changeStatus(
        int $orderId,
        OrderStatus $newStatus,
        ?int $changedBy = null,
        string $source = 'admin',
        ?string $note = null,
        bool $allowFraudReviewOverride = false,
    ): Order {
        $updatedOrder = DB::transaction(function () use (
            $orderId,
            $newStatus,
            $changedBy,
            $source,
            $note,
            $allowFraudReviewOverride,
        ) {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            $oldStatus = $order->status;

            if ($oldStatus === $newStatus) {
                return $order;
            }

            if ($newStatus === OrderStatus::CONFIRMED && ! $allowFraudReviewOverride) {
                $latestFraudCheck = $order->fraudChecks()->latest('checked_at')->first();

                if (
                    $order->fraud_check_mode !== 'skipped'
                    && (
                        ! $latestFraudCheck
                        || $latestFraudCheck->status->value !== 'completed'
                        || $latestFraudCheck->requires_review
                    )
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'A passing fraud check is required before confirming this order.',
                    ]);
                }
            }

            if ($order->payment_method === PaymentMethod::Manual && $order->payment_status === PaymentStatus::PENDING) {
                throw ValidationException::withMessages([
                    'status' => 'Review the manual payment in Payments before changing this order status.',
                ]);
            }

            $allowedTransitions = [
                OrderStatus::PENDING->value => [
                    OrderStatus::CONFIRMED,
                    OrderStatus::CANCELLED,
                ],
                OrderStatus::CONFIRMED->value => [
                    OrderStatus::PROCESSING,
                    OrderStatus::CANCELLED,
                ],
                OrderStatus::PROCESSING->value => [
                    OrderStatus::SHIPPED,
                    OrderStatus::CANCELLED,
                ],
                OrderStatus::SHIPPED->value => [
                    OrderStatus::DELIVERED,
                    OrderStatus::RETURNED,
                ],
                OrderStatus::DELIVERED->value => [
                    OrderStatus::RETURNED,
                ],
                OrderStatus::RETURNED->value => [
                    OrderStatus::REFUNDED,
                ],
                OrderStatus::CANCELLED->value => [],
                OrderStatus::REFUNDED->value => [],
            ];

            $allowed = $allowedTransitions[$oldStatus->value] ?? [];

            if (! in_array($newStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => sprintf(
                        'Cannot change order status from "%s" to "%s".',
                        $oldStatus->value,
                        $newStatus->value,
                    ),
                ]);
            }

            $order->status = $newStatus;

            if ($newStatus === OrderStatus::CONFIRMED) {
                $order->confirmed_at = now();
            }

            if ($newStatus === OrderStatus::CANCELLED) {
                $order->cancelled_at = now();
            }

            if ($newStatus === OrderStatus::DELIVERED) {
                $order->delivered_at = now();
            }

            $order->save();

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'old_status' => $oldStatus->value,
                'new_status' => $newStatus->value,
                'changed_by' => $changedBy,
                'source' => $source,
                'note' => $note,
            ]);

            return $order->refresh();
        });

        if ($newStatus === OrderStatus::CONFIRMED) {
            app(OrderNotificationService::class)->sendOrderConfirmationNotifications(
                $updatedOrder->loadMissing('items'),
            );

            app(CourierShipmentService::class)->queueForOrder(
                $updatedOrder,
                force: $updatedOrder->courier_booking_mode === 'manual',
            );
        }

        app(PushNotificationService::class)->orderStatusChanged($updatedOrder->loadMissing('user'));

        return $updatedOrder;
    }
}
