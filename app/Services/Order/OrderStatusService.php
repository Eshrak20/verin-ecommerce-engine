<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\Delivery\CourierShipmentService;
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
    ): Order {
        $updatedOrder = DB::transaction(function () use (
            $orderId,
            $newStatus,
            $changedBy,
            $source,
            $note
        ) {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            $oldStatus = $order->status;

            if ($oldStatus === $newStatus) {
                return $order;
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
            app(CourierShipmentService::class)->queueForOrder($updatedOrder);
        }

        return $updatedOrder;
    }
}
