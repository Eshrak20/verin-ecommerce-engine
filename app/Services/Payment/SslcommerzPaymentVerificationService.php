<?php

namespace App\Services\Payment;

use App\Enums\IntegrationLogStatus;
use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Models\Payment;
use App\Services\Integration\IntegrationLogService;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class SslcommerzPaymentVerificationService
{
    public function __construct(
        protected SslcommerzValidationService $validator,
        protected IntegrationSettingsService $settings,
        protected IntegrationLogService $logs,
        protected SslcommerzOrderConfirmationService $confirmationService,
    ) {
    }

    public function verify(int $paymentId, string $validationId): array
    {
        $payment = Payment::query()
            ->with('order')
            ->findOrFail($paymentId);

        if ($payment->status === PaymentStatus::PAID) {
            $orderConfirmed = $payment->order?->status === OrderStatus::CONFIRMED;

            return [
                'already_processed' => true,
                'payment_status' => PaymentStatus::PAID->value,
                'order_status' => $payment->order?->status?->value,
                'order_confirmed' => $orderConfirmed,
                'manual_review_required' => (bool) $payment->manual_review_required,
                'reason' => $payment->manual_review_reason,
            ];
        }

        try {
            // 1. Validate the transaction directly with SSLCOMMERZ.
            $result = $this->validator->validate(
                payment: $payment,
                validationId: $validationId,
                settings: $this->settings,
            );

            // 2. Handle risk-level 1.
            if ((string) ($result['risk_level'] ?? '0') === '1') {
                $markedForReview = $this->markForManualReview(
                    paymentId: $payment->id,
                    validationId: $validationId,
                    gatewayResponse: $result,
                );

                if (!$markedForReview) {
                    return [
                        'already_processed' => true,
                        'payment_status' => PaymentStatus::PAID->value,
                        'manual_review_required' => false,
                    ];
                }

                $this->logs->record(
                    provider: 'sslcommerz',
                    operation: 'payment_manual_review',
                    status: IntegrationLogStatus::SUCCESS,
                    referenceType: 'payment',
                    referenceId: $payment->id,
                    responseMetadata: [
                        'reason' => 'SSLCOMMERZ marked this transaction for manual review.',
                        'risk_level' => $result['risk_level'] ?? null,
                        'risk_title' => $result['risk_title'] ?? null,
                        'tran_id' => $result['tran_id'] ?? null,
                        'val_id' => $result['val_id'] ?? null,
                        'payment_status' => PaymentStatus::PENDING->value,
                    ],
                );

                return [
                    'payment_status' => PaymentStatus::PENDING->value,
                    'manual_review_required' => true,
                    'reason' => 'SSLCOMMERZ marked this transaction for manual review.',
                ];
            }

            // 3. Confirm payment and order.
            $confirmation = $this->confirmationService->confirm(
                payment: $payment,
                validationId: $validationId,
                gatewayResponse: $result,
            );

            // 4. Log confirmation result.
            $this->logs->record(
                provider: 'sslcommerz',
                operation: $confirmation['manual_review_required']
                ? 'payment_manual_review'
                : 'payment_confirmation',
                status: IntegrationLogStatus::SUCCESS,
                referenceType: 'payment',
                referenceId: $payment->id,
                responseMetadata: [
                    'tran_id' => $result['tran_id'] ?? null,
                    'val_id' => $result['val_id'] ?? null,
                    'payment_status' => $confirmation['payment_status'] ?? null,
                    'order_status' => $confirmation['order_status'] ?? null,
                    'already_processed' => $confirmation['already_processed'] ?? false,
                    'order_confirmed' => $confirmation['order_confirmed'] ?? false,
                    'manual_review_required' => $confirmation['manual_review_required'] ?? false,
                    'reason' => $confirmation['reason'] ?? null,
                ],
            );

            return $confirmation;
        } catch (Throwable $exception) {
            try {
                $this->logs->record(
                    provider: 'sslcommerz',
                    operation: 'payment_validation',
                    status: IntegrationLogStatus::FAILED,
                    referenceType: 'payment',
                    referenceId: $payment->id,
                    errorMessage: $exception->getMessage(),
                    responseMetadata: [
                        'validation_id' => $validationId,
                    ],
                );
            } catch (Throwable $loggingException) {
                report($loggingException);
            }

            throw $exception;
        }
    }

    private function markForManualReview(
        int $paymentId,
        string $validationId,
        array $gatewayResponse,
    ): bool {
        return DB::transaction(function () use ($paymentId, $validationId, $gatewayResponse, ): bool {
            $payment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($paymentId);

            if ($payment->status === PaymentStatus::PAID) {
                return false;
            }

            if (
                filled($payment->gateway_validation_id)
                && !hash_equals(
                    (string) $payment->gateway_validation_id,
                    $validationId,
                )
            ) {
                throw new RuntimeException(
                    'This payment already has a different gateway validation ID.'
                );
            }

            $payment->gateway_validation_id = $validationId;
            $payment->manual_review_required = true;
            $payment->manual_review_reason =
                'SSLCOMMERZ marked this transaction for manual review.';
            $payment->manual_reviewed_at = null;
            $payment->manual_reviewed_by = null;

            $payment->gateway_response = [
                'status' => $gatewayResponse['status'] ?? null,
                'tran_id' => $gatewayResponse['tran_id'] ?? null,
                'val_id' => $gatewayResponse['val_id'] ?? null,
                'amount' => $gatewayResponse['amount'] ?? null,
                'currency' => $gatewayResponse['currency'] ?? null,
                'risk_level' => $gatewayResponse['risk_level'] ?? null,
                'risk_title' => $gatewayResponse['risk_title'] ?? null,
            ];

            $payment->save();

            return true;
        }, 3);
    }
}
