<?php

namespace App\Jobs;

use App\Enums\Fraud\FraudCheckStatus;
use App\Enums\Fraud\FraudScoreType;
use App\Enums\IntegrationLogStatus;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\Fraud\FraudCheckService;
use App\Services\Integration\IntegrationLogService;
use App\Services\Notification\PushNotificationService;
use App\Services\Order\OrderAutomationService;
use App\Services\Order\OrderStatusService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Throwable;

class CheckOrderFraud implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public array $backoff = [15, 60];

    public function __construct(public int $orderId) {}

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping("fraud-check:{$this->orderId}"))
                ->expireAfter(120),
        ];
    }

    public function handle(
        FraudCheckService $fraudService,
        OrderAutomationService $automation,
        IntegrationLogService $logs,
        PushNotificationService $notifications,
    ): void {
        $order = Order::query()->findOrFail($this->orderId);

        try {
            $result = $fraudService->check($order);

            $rawScore = $result['score'] ?? null;
            $score = is_numeric($rawScore) ? (float) $rawScore : null;

            if ($score !== null && ! is_finite($score)) {
                $score = null;
            }

            $scoreType = FraudScoreType::tryFrom(
                (string) ($result['score_type'] ?? '')
            );

            $requiresReview = $automation->requiresManualFraudReview(
                $score,
                $scoreType,
            );

            $order->fraudChecks()->create([
                'provider' => $result['provider'] ?? $fraudService->providerName(),
                'status' => FraudCheckStatus::COMPLETED,
                'score' => $score,
                'score_type' => $scoreType,
                'requires_review' => $requiresReview,
                'provider_reference' => $result['provider_reference'] ?? null,
                'result' => $result['result'] ?? null,
                'checked_at' => now(),
            ]);

            $order->forceFill([
                'fraud_reviewed_at' => now(),
                'fraud_reviewed_by' => null,
            ])->save();

            $logs->record(
                provider: $result['provider'] ?? $fraudService->providerName(),
                operation: 'check_order',
                status: IntegrationLogStatus::SUCCESS,
                referenceType: 'order',
                referenceId: $order->id,
                responseMetadata: [
                    'score' => $score,
                    'score_type' => $scoreType?->value,
                    'requires_review' => $requiresReview,
                ],
            );

            if ($requiresReview) {
                $notifications->fraudReviewRequired($order);
            }

            if (
                ! $requiresReview
                && $automation->shouldAutoConfirmAfterFraud($order)
            ) {
                app(OrderStatusService::class)->changeStatus(
                    orderId: $order->id,
                    newStatus: OrderStatus::CONFIRMED,
                    source: 'automation',
                    note: 'Automatically confirmed after a passing fraud check.',
                );
            }
        } catch (Throwable $exception) {
            $isFinalAttempt = $this->attempts() >= $this->tries;

            $logs->record(
                provider: $fraudService->providerName(),
                operation: 'check_order',
                status: IntegrationLogStatus::FAILED,
                referenceType: 'order',
                referenceId: $order->id,
                errorMessage: $exception->getMessage(),
            );

            // Save the unavailable result only when the job has exhausted retries.
            if ($isFinalAttempt) {
                $fraudService->saveUnavailable(
                    $order,
                    $exception->getMessage(),
                );
            }

            throw $exception;
        }
    }
}
