<?php

namespace App\Console\Commands;

use App\Enums\InventoryReservationStatus;
use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\InventoryReservation;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Coupons\CouponRedemptionService;
use App\Services\Order\OrderReservationService;
use App\Services\Order\OrderStatusService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOnlinePaymentReservations extends Command
{
    protected $signature = 'orders:expire-online-reservations';

    protected $description =
        'Release expired reservations for unpaid online orders';

    public function handle(
        OrderReservationService $reservationService,
        OrderStatusService $orderStatusService,
        CouponRedemptionService $couponRedemptionService,
    ): int {
        $orderIds = InventoryReservation::query()
            ->where('status', InventoryReservationStatus::RESERVED->value)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->whereNotNull('order_id')
            ->distinct()
            ->orderBy('order_id')
            ->pluck('order_id');

        $expiredCount = 0;

        foreach ($orderIds as $orderId) {
            $expired = DB::transaction(function () use (
                $orderId,
                $reservationService,
                $orderStatusService,
                $couponRedemptionService,
            ): bool {
                /*
                 * Lock order payments first.
                 *
                 * Payment confirmation also locks Payment before Order.
                 * Locking all payment records (not only pending ones) helps
                 * synchronize with callbacks and verification jobs.
                 */
                $payments = Payment::query()
                    ->where('order_id', $orderId)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                // Lock the order after its payment records.
                $order = Order::query()
                    ->lockForUpdate()
                    ->find($orderId);

                if (! $order) {
                    return false;
                }

                // Only expire unpaid, pending SSLCOMMERZ orders.
                if (
                    $order->status !== OrderStatus::PENDING ||
                    $order->payment_method !== PaymentMethod::SSLCOMMERZ ||
                    $order->payment_status !== PaymentStatus::PENDING
                ) {
                    return false;
                }

                // Recheck expiry after acquiring the order lock.
                $hasExpiredReservation = InventoryReservation::query()
                    ->where('order_id', $order->id)
                    ->where('status', InventoryReservationStatus::RESERVED->value)
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now())
                    ->exists();

                if (! $hasExpiredReservation) {
                    return false;
                }

                /*
                 * Lock order -> reservations -> inventory.
                 * The reservation service handles the last two locks.
                 */
                $reservationService->releaseForOrder($order);
                $couponRedemptionService->release($order);

                // Cancel any payment records that are still pending.
                foreach ($payments as $payment) {
                    if ($payment->status === PaymentStatus::PENDING) {
                        $payment->status = PaymentStatus::CANCELLED;
                        $payment->save();
                    }
                }

                $order->payment_status = PaymentStatus::CANCELLED;
                $order->save();

                // Change order status and create history consistently.
                $orderStatusService->changeStatus(
                    orderId: $order->id,
                    newStatus: OrderStatus::CANCELLED,
                    changedBy: null,
                    source: 'reservation_expiry',
                    note: 'Online payment reservation expired.',
                );

                return true;
            }, 3);

            if ($expired) {
                $expiredCount++;
            }
        }

        $this->info("Expired {$expiredCount} online order(s).");

        return self::SUCCESS;
    }
}
