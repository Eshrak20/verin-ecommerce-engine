<?php

namespace App\Services\Delivery\Drivers;

use App\Models\CourierShipment;
use App\Services\Delivery\Contracts\CourierGateway;
use RuntimeException;

class SteadfastCourierGateway implements CourierGateway
{
    public function __construct(
        private SteadfastApiClient $client,
    ) {}

    public function book(
        CourierShipment $shipment,
        string $idempotencyKey,
    ): array {
        $shipment->loadMissing(['order.items', 'courierProvider']);
        $order = $shipment->order;

        if (! $order || ! $shipment->courierProvider) {
            throw new RuntimeException(
                'A shipment order and courier provider are required.'
            );
        }

        $response = $this->client->createOrder(
            $shipment->courierProvider,
            [
                'invoice' => $order->order_number,
                'recipient_name' => $order->customer_name,
                'recipient_phone' => $order->customer_phone,
                'recipient_address' => $this->formatAddress(
                    $order->shipping_address ?? [],
                ),
                'cod_amount' => $shipment->cod_amount,
                'note' => $order->customer_note,
                'item_description' => $order->items
                    ->map(fn ($item): string => sprintf(
                        '%s%s x %s',
                        $item->product_name,
                        filled($item->variant_name)
                            ? ' - '.$item->variant_name
                            : '',
                        $item->quantity,
                    ))
                    ->implode(', '),
                'total_lot' => (int) $order->items->sum('quantity'),
                'delivery_type' => (int) (($shipment->courierProvider
                    ->settings ?? [])['delivery_type'] ?? 0),
            ],
        );

        $data = $this->data($response);

        return [
            'consignment_id' => $this->firstValue(
                $data,
                ['consignment_id', 'consignmentId'],
            ),
            'tracking_code' => $this->firstValue(
                $data,
                ['tracking_code', 'trackingCode'],
            ),
            'provider_reference' => $this->firstValue(
                $data,
                ['invoice', 'reference', 'provider_reference'],
            ) ?? $idempotencyKey,
            'delivery_charge' => $this->firstValue(
                $data,
                ['delivery_charge', 'deliveryCharge'],
            ),
            'response' => $response,
        ];
    }

    public function findBooking(
        CourierShipment $shipment,
    ): ?array {
        $shipment->loadMissing(['order', 'courierProvider']);

        if (! $shipment->courierProvider) {
            throw new RuntimeException('No courier provider is assigned.');
        }

        $response = $shipment->consignment_id
            ? $this->client->findByConsignmentId(
                $shipment->courierProvider,
                $shipment->consignment_id,
            )
            : $this->client->findByInvoice(
                $shipment->courierProvider,
                $shipment->order->order_number,
            );

        $data = $this->data($response);

        if (! $this->hasBookingIdentifier($data)) {
            return null;
        }

        return [
            'consignment_id' => $this->firstValue(
                $data,
                ['consignment_id', 'consignmentId'],
            ),
            'tracking_code' => $this->firstValue(
                $data,
                ['tracking_code', 'trackingCode'],
            ),
            'provider_reference' => $this->firstValue(
                $data,
                ['invoice', 'reference', 'provider_reference'],
            ),
            'delivery_charge' => $this->firstValue(
                $data,
                ['delivery_charge', 'deliveryCharge'],
            ),
            'response' => $response,
        ];
    }

    private function formatAddress(array $address): string
    {
        return collect($address)
            ->filter(fn ($value): bool => is_scalar($value) && filled($value))
            ->values()
            ->implode(', ');
    }

    private function data(array $response): array
    {
        $data = $response['consignment']
            ?? $response['data']
            ?? $response;

        return is_array($data) ? $data : [];
    }

    private function hasBookingIdentifier(array $data): bool
    {
        return filled($this->firstValue(
            $data,
            ['consignment_id', 'consignmentId', 'tracking_code', 'trackingCode'],
        ));
    }

    private function firstValue(array $data, array $keys): mixed
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && filled($data[$key])) {
                return $data[$key];
            }
        }

        return null;
    }
}
