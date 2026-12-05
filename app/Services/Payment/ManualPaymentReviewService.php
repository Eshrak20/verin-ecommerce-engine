<?php

namespace App\Services\Payment;

use App\Enums\Fraud\FraudCheckStatus;
use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\Coupons\CouponRedemptionService;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Order\OrderReservationService;
use App\Services\Order\OrderStatusService;
use App\Support\Rbac\AuthorizesPermissions;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManualPaymentReviewService
{
    public function __construct(
        private OrderReservationService $reservations,
        private CouponRedemptionService $coupons,
        private OrderStatusService $orderStatuses,
    ) {}

    public function review(Payment $payment, User $reviewer, bool $approved, string $notes): void
    {
        if (! AuthorizesPermissions::check($reviewer, 'payments.verify_manual')) {
            throw new AuthorizationException('You do not have permission to verify manual payments.');
        }

        DB::transaction(function () use ($payment, $reviewer, $approved, $notes): void {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            $order = Order::query()->lockForUpdate()->findOrFail($payment->order_id);

            if ($payment->payment_method !== PaymentMethod::Manual
                || $payment->status !== PaymentStatus::PENDING
                || ! $payment->manual_review_required
                || ! isset(IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS[$payment->gateway])
                || blank($payment->transaction_id)
                || $order->payment_method !== PaymentMethod::Manual
                || $order->payment_status !== PaymentStatus::PENDING
                || $order->status !== OrderStatus::PENDING
                || $payment->amount !== $order->total_amount
                || $payment->currency !== $order->currency
            ) {
                throw ValidationException::withMessages([
                    'manual_review_notes' => 'This payment is no longer eligible for manual review.',
                ]);
            }

            if ($approved) {
                $inventoryIssue = $this->reservations->fulfillForOrder($order);

                if ($inventoryIssue !== null) {
                    throw ValidationException::withMessages(['manual_review_notes' => $inventoryIssue]);
                }

                $this->coupons->apply($order);
            } else {
                $this->reservations->releaseForOrder($order);
                $this->coupons->release($order);
            }

            $status = $approved ? PaymentStatus::PAID : PaymentStatus::FAILED;
            $reviewedAt = now();

            $payment->update([
                'status' => $status,
                'paid_at' => $approved ? $reviewedAt : null,
                'failed_at' => $approved ? null : $reviewedAt,
                'manual_review_required' => false,
                'manual_review_notes' => $notes,
                'manual_reviewed_at' => $reviewedAt,
                'manual_reviewed_by' => $reviewer->getKey(),
            ]);

            $order->update(['payment_status' => $status]);

            if (! $approved) {
                $this->orderStatuses->changeStatus(
                    orderId: $order->id,
                    newStatus: OrderStatus::CANCELLED,
                    changedBy: $reviewer->getKey(),
                    source: 'admin',
                    note: 'Manual mobile payment rejected.',
                );

                return;
            }

            $latestFraudCheck = $order->fraudChecks()
                ->latest('checked_at')
                ->first();

            $fraudPassed = $order->fraud_check_mode === 'skipped'
                || (
                    $latestFraudCheck?->status === FraudCheckStatus::COMPLETED
                    && ! $latestFraudCheck->requires_review
                );

            if ($fraudPassed) {
                $this->orderStatuses->changeStatus(
                    orderId: $order->id,
                    newStatus: OrderStatus::CONFIRMED,
                    changedBy: $reviewer->getKey(),
                    source: 'admin',
                    note: 'Manual mobile payment verified and fraud check passed.',
                );
            }
        }, 3);
    }
}
