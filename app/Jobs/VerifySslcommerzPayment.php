<?php

namespace App\Jobs;

use App\Enums\IntegrationLogStatus;
use App\Enums\Payment\PaymentStatus;
use App\Models\Payment;
use App\Services\Integration\IntegrationLogService;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Payment\SslcommerzOrderConfirmationService;
use App\Services\Payment\SslcommerzValidationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class VerifySslcommerzPayment implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 4;

    public int $timeout = 30;

    public array $backoff = [10, 30, 90];

    /**
     * Keep duplicate dispatches for the same payment
     * from entering the queue simultaneously.
     */
    public int $uniqueFor = 300;

    public function __construct(
        public int $paymentId,
        public string $validationId,
    ) {
    }

    public function uniqueId(): string
    {
        return "sslcommerz-payment:{$this->paymentId}";
    }

    /**
     * Prevent concurrent processing of the same payment.
     */
    public function middleware(): array
    {
        return [
            (new WithoutOverlapping($this->uniqueId()))
                ->expireAfter(120),
        ];
    }

    public function handle(
        SslcommerzValidationService $validator,
        IntegrationSettingsService $settings,
        IntegrationLogService $logs,
        SslcommerzOrderConfirmationService $confirmationService,
    ): void {
        $payment = Payment::query()
            ->with('order')
            ->findOrFail($this->paymentId);

        /*
         * Already-paid payments must not be processed again.
         */
        if ($payment->status === PaymentStatus::PAID) {
            return;
        }

        try {
            /*
             * Step 1: Validate directly with SSLCOMMERZ.
             */
            $result = $validator->validate(
                payment: $payment,
                validationId: $this->validationId,
                settings: $settings,
            );

            /*
             * Step 2: Handle risk-level 1.
             *
             * Keep payment pending.
             * Require manual review.
             * Do not confirm the order.
             * Do not fulfil inventory.
             */
            if ((string) ($result['risk_level'] ?? '0') === '1') {
                $markedForReview = $this->markForManualReview(
                    paymentId: $payment->id,
                    validationId: $this->validationId,
                    gatewayResponse: $result,
                );

                if (! $markedForReview) {
                    return;
                }

                $logs->record(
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

                return;
            }

            /*
             * Step 3: Confirm the validated payment.
             *
             * The confirmation service handles database locking,
             * idempotency, reservation checks, inventory updates,
             * order status changes, and manual recovery.
             */
            $confirmation = $confirmationService->confirm(
                payment: $payment,
                validationId: $this->validationId,
                gatewayResponse: $result,
            );

            /*
             * Step 4: Record the result.
             */
            $logs->record(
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
        } catch (Throwable $exception) {
            /*
             * A temporary API or network failure must not
             * automatically mark the payment as failed.
             */
            try {
                $logs->record(
                    provider: 'sslcommerz',
                    operation: 'payment_validation',
                    status: IntegrationLogStatus::FAILED,
                    referenceType: 'payment',
                    referenceId: $payment->id,
                    errorMessage: $exception->getMessage(),
                    responseMetadata: [
                        'validation_id' => $this->validationId,
                        'attempt' => $this->attempts(),
                    ],
                );
            } catch (Throwable $loggingException) {
                report($loggingException);
            }

            throw $exception;
        }
    }

    /**
     * Mark a validated risky transaction for manual review.
     *
     * Returns false if another worker has already marked
     * the payment as paid.
     */
    private function markForManualReview(
        int $paymentId,
        string $validationId,
        array $gatewayResponse,
    ): bool {
        return DB::transaction(function () use (
            $paymentId,
            $validationId,
            $gatewayResponse,
        ): bool {
            $payment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($paymentId);

            if ($payment->status === PaymentStatus::PAID) {
                return false;
            }

            if (
                filled($payment->gateway_validation_id)
                && ! hash_equals(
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
