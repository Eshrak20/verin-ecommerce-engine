<?php

namespace App\Services\Payment;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Coupons\CouponRedemptionService;
use App\Services\Order\OrderReservationService;
use App\Services\Order\OrderStatusService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SslcommerzOrderConfirmationService
{
    public function __construct(
        private OrderStatusService $orderStatusService,
        private OrderReservationService $reservationService,
        private CouponRedemptionService $couponRedemptionService,
    ) {}

    /**
     * Confirm a successfully validated SSLCOMMERZ payment.
     *
     * A payment is recorded as PAID even if the order cannot safely
     * be confirmed. In that case, manual recovery is required.
     */
    public function confirm(
        Payment $payment,
        string $validationId,
        array $gatewayResponse,
    ): array {
        return DB::transaction(function () use (
            $payment,
            $validationId,
            $gatewayResponse,
        ): array {
            /*
             * Always lock payment first, then order.
             */
            $lockedPayment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($lockedPayment->order_id);

            /*
             * Idempotency:
             * Do not consume inventory twice.
             */
            if ($lockedPayment->status === PaymentStatus::PAID) {
                return $this->result(
                    paymentStatus: PaymentStatus::PAID,
                    orderStatus: $order->status,
                    alreadyProcessed: true,
                    orderConfirmed: $order->status === OrderStatus::CONFIRMED,
                    manualReviewRequired: (bool) $lockedPayment->manual_review_required,
                    reason: $lockedPayment->manual_review_reason,
                );
            }

            /*
             * Verify payment and order gateway.
             */
            if (
                $lockedPayment->gateway !== 'sslcommerz'
                || $lockedPayment->payment_method !== PaymentMethod::SSLCOMMERZ
            ) {
                throw new RuntimeException(
                    'This payment does not belong to SSLCOMMERZ.'
                );
            }

            if ($order->payment_method !== PaymentMethod::SSLCOMMERZ) {
                throw new RuntimeException(
                    'This order does not belong to SSLCOMMERZ.'
                );
            }

            /*
             * Verify the gateway response before making any changes.
             */
            $this->verifyGatewayResponse(
                payment: $lockedPayment,
                validationId: $validationId,
                gatewayResponse: $gatewayResponse,
            );

            /*
             * Do not overwrite an existing, different validation ID.
             */
            if (
                filled($lockedPayment->gateway_validation_id)
                && ! hash_equals(
                    (string) $lockedPayment->gateway_validation_id,
                    $validationId,
                )
            ) {
                throw new RuntimeException(
                    'This payment already has a different gateway validation ID.'
                );
            }

            /*
             * Another payment may already have paid this order.
             */
            if ($order->payment_status === PaymentStatus::PAID) {
                return $this->recordPaymentForManualReview(
                    payment: $lockedPayment,
                    order: $order,
                    validationId: $validationId,
                    gatewayResponse: $gatewayResponse,
                    reason: 'The order has already been paid through another payment.',
                );
            }

            /*
             * Only pending orders can be automatically confirmed.
             */
            if ($order->status !== OrderStatus::PENDING) {
                return $this->recordPaymentForManualReview(
                    payment: $lockedPayment,
                    order: $order,
                    validationId: $validationId,
                    gatewayResponse: $gatewayResponse,
                    reason: 'The order is no longer pending and requires manual review.',
                );
            }

            $inventoryIssue = $this->reservationService->fulfillForOrder($order);

            if ($inventoryIssue !== null) {
                return $this->recordPaymentForManualReview(
                    payment: $lockedPayment,
                    order: $order,
                    validationId: $validationId,
                    gatewayResponse: $gatewayResponse,
                    reason: $inventoryIssue,
                );
            }

            $this->markPaymentAsPaid($lockedPayment, $validationId, $gatewayResponse);

            /*
             * Update order payment status.
             */
            $order->payment_status = PaymentStatus::PAID;
            $order->save();
            $this->couponRedemptionService->apply($order);

            /*
             * Change order status through the existing status service.
             */
            $confirmedOrder = $this->orderStatusService->changeStatus(
                orderId: $order->id,
                newStatus: OrderStatus::CONFIRMED,
                changedBy: null,
                source: 'sslcommerz',
                note: 'Order automatically confirmed after successful SSLCOMMERZ payment validation.',
            );

            return $this->result(
                paymentStatus: PaymentStatus::PAID,
                orderStatus: $confirmedOrder->status,
                alreadyProcessed: false,
                orderConfirmed: true,
                manualReviewRequired: false,
            );
        }, 3);
    }

    /**
     * Verify the gateway response again before recording payment.
     *
     * This protects the confirmation service if it is called
     * from somewhere other than the verification job in the future.
     */
    private function verifyGatewayResponse(
        Payment $payment,
        string $validationId,
        array $gatewayResponse,
    ): void {
        if (! in_array(
            strtoupper((string) ($gatewayResponse['status'] ?? '')),
            ['VALID', 'VALIDATED'],
            true,
        )) {
            throw new RuntimeException(
                'SSLCOMMERZ payment validation was not successful.'
            );
        }

        $gatewayTransactionId = (string) ($gatewayResponse['tran_id'] ?? '');

        if (
            blank($gatewayTransactionId)
            || ! hash_equals(
                (string) $payment->transaction_id,
                $gatewayTransactionId,
            )
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction ID does not match.'
            );
        }

        $gatewayValidationId = (string) ($gatewayResponse['val_id'] ?? '');

        if (
            blank($gatewayValidationId)
            || ! hash_equals($validationId, $gatewayValidationId)
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ validation ID does not match.'
            );
        }

        if (
            $this->toMinorUnits($gatewayResponse['amount'] ?? null)
            !== $this->toMinorUnits($payment->amount)
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction amount does not match.'
            );
        }

        $gatewayCurrency = strtoupper(
            trim((string) ($gatewayResponse['currency'] ?? ''))
        );

        $paymentCurrency = strtoupper(
            trim((string) $payment->currency)
        );

        if (
            blank($gatewayCurrency)
            || $gatewayCurrency !== $paymentCurrency
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction currency does not match.'
            );
        }
    }

    /**
     * Record a valid payment without automatically confirming
     * the order when its state or inventory is no longer safe.
     */
    private function recordPaymentForManualReview(
        Payment $payment,
        Order $order,
        string $validationId,
        array $gatewayResponse,
        string $reason,
    ): array {
        $this->markPaymentAsPaid(
            payment: $payment,
            validationId: $validationId,
            gatewayResponse: $gatewayResponse,
        );

        $payment->manual_review_required = true;
        $payment->manual_review_reason = $reason;
        $payment->manual_reviewed_at = null;
        $payment->manual_reviewed_by = null;
        $payment->save();

        $order->payment_status = PaymentStatus::PAID;
        $order->save();

        return $this->result(
            paymentStatus: PaymentStatus::PAID,
            orderStatus: $order->status,
            alreadyProcessed: false,
            orderConfirmed: false,
            manualReviewRequired: true,
            reason: $reason,
        );
    }

    /**
     * Persist gateway-validated payment details.
     */
    private function markPaymentAsPaid(
        Payment $payment,
        string $validationId,
        array $gatewayResponse,
    ): void {
        $payment->status = PaymentStatus::PAID;
        $payment->gateway_validation_id = $validationId;
        $payment->paid_at = now();

        /*
         * Clear any previous review state when a payment is
         * successfully processed through the normal confirmation path.
         */
        $payment->manual_review_required = false;
        $payment->manual_review_reason = null;
        $payment->manual_reviewed_at = null;
        $payment->manual_reviewed_by = null;

        $payment->gateway_response = [
            'status' => $gatewayResponse['status'] ?? null,
            'tran_id' => $gatewayResponse['tran_id'] ?? null,
            'val_id' => $gatewayResponse['val_id'] ?? null,
            'amount' => $gatewayResponse['amount'] ?? null,
            'currency' => $gatewayResponse['currency'] ?? null,
            'risk_level' => $gatewayResponse['risk_level'] ?? null,
        ];

        $payment->save();
    }

    /**
     * Convert a monetary amount into integer minor units.
     */
    private function toMinorUnits(string|int|float|null $amount): int
    {
        $amount = trim((string) ($amount ?? ''));

        if (! preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new RuntimeException(
                'Invalid payment amount.'
            );
        }

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            '',
        );

        return ((int) $whole * 100)
            + (int) str_pad($fraction, 2, '0');
    }

    /**
     * Return a consistent confirmation response.
     */
    private function result(
        PaymentStatus $paymentStatus,
        OrderStatus $orderStatus,
        bool $alreadyProcessed,
        bool $orderConfirmed,
        bool $manualReviewRequired,
        ?string $reason = null,
    ): array {
        return [
            'payment_status' => $paymentStatus->value,
            'order_status' => $orderStatus->value,
            'already_processed' => $alreadyProcessed,
            'order_confirmed' => $orderConfirmed,
            'manual_review_required' => $manualReviewRequired,
            'reason' => $reason,
        ];
    }
}
