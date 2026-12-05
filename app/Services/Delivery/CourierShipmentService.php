<?php

namespace App\Services\Delivery;

use App\Enums\Order\PaymentMethod;
use App\Jobs\BookCourierShipment;
use App\Models\CourierShipment;
use App\Models\Order;
use App\Services\Order\OrderAutomationService;
use Illuminate\Support\Str;

class CourierShipmentService
{
    public function __construct(
        private OrderAutomationService $automation,
    ) {}

    public function queueForOrder(Order $order, bool $force = false): ?CourierShipment
    {
        if ($order->courier_booking_mode === 'skipped') {
            return null;
        }

        if (! $force && $order->courier_booking_mode !== 'automatic') {
            return null;
        }

        $providerId = $this->automation->activeProvider()?->id;

        if (! $providerId) {
            return null;
        }

        $shipment = CourierShipment::query()->firstOrCreate(
            ['order_id' => $order->id],
            [
                'courier_provider_id' => $providerId,
                'cod_amount' => $order->payment_method === PaymentMethod::COD
                    ? $order->total_amount
                    : 0,
                'delivery_charge' => $order->shipping_charge,
                'idempotency_key' => (string) Str::uuid(),
            ],
        );

        if ($shipment->wasRecentlyCreated) {
            BookCourierShipment::dispatch($shipment->id)->afterCommit();
        }

        return $shipment;
    }
}
