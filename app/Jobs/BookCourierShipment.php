<?php

namespace App\Jobs;

use App\Enums\IntegrationLogStatus;
use App\Models\CourierShipment;
use App\Services\Delivery\CourierBookingService;
use App\Services\Integration\IntegrationLogService;
use App\Services\Notification\PushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Throwable;

class BookCourierShipment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // An uncertain booking must be reconciled before another attempt.
    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(public int $shipmentId) {}

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping("courier-shipment:{$this->shipmentId}"))
                ->expireAfter(180),
        ];
    }

    public function handle(
        CourierBookingService $bookingService,
        IntegrationLogService $logs,
        PushNotificationService $notifications,
    ): void {
        try {
            $shipment = $bookingService->book($this->shipmentId);

            $logs->record(
                provider: $shipment->courierProvider?->code ?? 'courier',
                operation: 'book_shipment',
                status: IntegrationLogStatus::SUCCESS,
                referenceType: 'courier_shipment',
                referenceId: $shipment->id,
                responseMetadata: [
                    'status' => $shipment->status->value,
                    'consignment_id' => $shipment->consignment_id,
                    'tracking_code' => $shipment->tracking_code,
                ],
            );
        } catch (Throwable $exception) {
            $logs->record(
                provider: 'courier',
                operation: 'book_shipment',
                status: IntegrationLogStatus::FAILED,
                referenceType: 'courier_shipment',
                referenceId: $this->shipmentId,
                errorMessage: $exception->getMessage(),
            );

            $shipment = CourierShipment::query()
                ->with('order')
                ->find($this->shipmentId);

            if ($shipment) {
                $notifications->courierBookingFailed($shipment);
            }

            // Don't throw here: the booking outcome may be unknown.
            // Reconciliation must happen before an admin or worker retries.
        }
    }
}
