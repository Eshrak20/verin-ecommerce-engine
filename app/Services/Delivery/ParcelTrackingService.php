<?php

namespace App\Services\Delivery;

use App\Enums\Delivery\CourierShipmentStatus;
use App\Models\CourierShipment;
use App\Services\Delivery\Drivers\SteadfastApiClient;
use App\Services\Notification\PushNotificationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ParcelTrackingService
{
    public function __construct(
        private SteadfastApiClient $steadfast,
        private PushNotificationService $notifications,
    ) {}

    public function refresh(CourierShipment $shipment): void
    {
        $provider = $shipment->courierProvider;

        if (! $provider?->is_enabled
            || ! in_array(strtolower(trim($provider->code)), ['st', 'steadfast'], true)
            || (! $shipment->consignment_id && ! $shipment->tracking_code)
            || in_array($shipment->status, [
                CourierShipmentStatus::DELIVERED,
                CourierShipmentStatus::PartiallyDelivered,
                CourierShipmentStatus::CANCELLED,
                CourierShipmentStatus::RETURNED,
            ], true)
            || ! Cache::add("parcel-tracking:{$shipment->id}", true, 60)
        ) {
            return;
        }

        try {
            $response = $shipment->consignment_id
                ? $this->steadfast->findByConsignmentId($provider, $shipment->consignment_id)
                : $this->steadfast->findByTrackingCode($provider, $shipment->tracking_code);
        } catch (RuntimeException) {
            Log::warning('Courier parcel status could not be refreshed.', ['shipment_id' => $shipment->id]);

            return;
        }

        $status = match ($response['delivery_status'] ?? null) {
            'picked_up' => CourierShipmentStatus::PICKED_UP,
            'in_transit' => CourierShipmentStatus::IN_TRANSIT,
            'hold' => CourierShipmentStatus::OnHold,
            'delivered' => CourierShipmentStatus::DELIVERED,
            'partial_delivered' => CourierShipmentStatus::PartiallyDelivered,
            'failed' => CourierShipmentStatus::FAILED,
            'cancelled' => CourierShipmentStatus::CANCELLED,
            'returned' => CourierShipmentStatus::RETURNED,
            default => null,
        };

        if ($status === null || $status === $shipment->status) {
            return;
        }

        $changes = ['status' => $status];

        if ($status === CourierShipmentStatus::DELIVERED && $shipment->delivered_at === null) {
            $changes['delivered_at'] = now();
        }

        CourierShipment::query()
            ->whereKey($shipment->id)
            ->where('status', $shipment->status->value)
            ->update($changes);

        $shipment->refresh();

        if (in_array($status, [
            CourierShipmentStatus::FAILED,
            CourierShipmentStatus::CANCELLED,
            CourierShipmentStatus::RETURNED,
        ], true)) {
            $this->notifications->courierDeliveryFailed($shipment);
        }
    }
}
