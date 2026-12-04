<?php

namespace App\Services\Delivery;

use App\Enums\Delivery\CourierShipmentStatus;
use App\Models\CourierProvider;
use App\Models\CourierShipment;
use App\Services\Delivery\Contracts\CourierGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CourierBookingService
{
    public function __construct(
        private CourierGatewayResolver $gatewayResolver,
    ) {}


    public function book(int $shipmentId): CourierShipment
    {

        $shipment = DB::transaction(function () use ($shipmentId) {

            $shipment = CourierShipment::query()
                ->lockForUpdate()
                ->findOrFail($shipmentId);

            if (
                in_array($shipment->status, [
                    CourierShipmentStatus::BOOKED,
                    CourierShipmentStatus::PICKED_UP,
                    CourierShipmentStatus::IN_TRANSIT,
                    CourierShipmentStatus::DELIVERED,
                ], true)
            ) {
                return null;
            }

            if (
                $shipment->consignment_id
                || $shipment->tracking_code
            ) {
                // A previous booking may already have succeeded.
                // Do not create another shipment.
                return null;
            }

            if ($shipment->status === CourierShipmentStatus::BOOKING) {
                // A prior worker may have timed out after the provider
                // accepted the booking. Reconcile before resubmitting.
                return $shipment;
            }

            $shipment->idempotency_key ??= (string) Str::uuid();
            $shipment->status = CourierShipmentStatus::BOOKING;
            $shipment->failure_reason = null;
            $shipment->save();

            return $shipment->fresh(['order', 'courierProvider']);
        });

        if (! $shipment) {
            return CourierShipment::query()->findOrFail($shipmentId);
        }

        $provider = $shipment->courierProvider;

        if (! $provider) {
            throw new RuntimeException(
                'No courier provider is assigned to this shipment.'
            );
        }

        $gateway = $this->gatewayResolver->resolve($provider);

        try {
            // Always reconcile first. Never blindly retry an uncertain booking.
            $existing = $gateway->findBooking($shipment);

            if ($existing !== null) {
                return $this->markBooked($shipment->id, $existing);
            }

            $result = $gateway->book(
                $shipment,
                $shipment->idempotency_key,
            );

            return $this->markBooked($shipment->id, $result);
        } catch (\Throwable $exception) {
            // Keep status=booking because the remote outcome may be uncertain.
            CourierShipment::query()
                ->whereKey($shipment->id)
                ->update([
                    'failure_reason' =>
                    'Booking outcome unknown. Reconcile with provider before retrying.',
                ]);

            throw $exception;
        }
    }

    private function markBooked(
        int $shipmentId,
        array $result,
    ): CourierShipment {
        if (empty($result['consignment_id']) && empty($result['tracking_code'])) {
            throw new RuntimeException(
                'Courier response did not include a booking identifier.'
            );
        }

        return DB::transaction(function () use ($shipmentId, $result) {
            $shipment = CourierShipment::query()
                ->lockForUpdate()
                ->findOrFail($shipmentId);

            // Protect against another worker completing the same shipment.
            if (
                $shipment->consignment_id
                || $shipment->tracking_code
            ) {
                return $shipment;
            }

            $shipment->consignment_id = $result['consignment_id'] ?? null;
            $shipment->tracking_code = $result['tracking_code'] ?? null;
            $shipment->provider_reference = $result['provider_reference'] ?? null;
            $shipment->delivery_charge = $result['delivery_charge'] ?? $shipment->delivery_charge;
            $shipment->provider_response = $result['response'] ?? [];
            $shipment->status = CourierShipmentStatus::BOOKED;
            $shipment->booked_at = now();
            $shipment->failure_reason = null;
            $shipment->save();

            return $shipment;
        });
    }
}
