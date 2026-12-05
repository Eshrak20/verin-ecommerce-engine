<?php

namespace Tests\Unit;

use App\Models\CourierProvider;
use App\Models\CourierShipment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Delivery\Drivers\SteadfastApiClient;
use App\Services\Delivery\Drivers\SteadfastCourierGateway;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SteadfastCourierGatewayTest extends TestCase
{
    public function test_it_creates_a_steadfast_order_from_an_order_snapshot(): void
    {
        Http::fake([
            'https://portal.packzy.com/api/v1/create_order' => Http::response([
                'status' => 200,
                'data' => [
                    'consignment_id' => 'CONS-123',
                    'tracking_code' => 'TRK-123',
                ],
            ]),
        ]);

        $provider = new CourierProvider([
            'code' => 'steadfast',
            'credentials' => [
                'api_key' => 'test-api-key',
                'secret_key' => 'test-secret-key',
            ],
            'settings' => ['delivery_type' => 0],
        ]);

        $order = new Order([
            'order_number' => 'ORD-TEST-1',
            'customer_name' => 'Test Customer',
            'customer_phone' => '01700000000',
            'shipping_address' => [
                'address' => '12 Test Road',
                'city' => 'Dhaka',
                'district' => 'Dhaka',
            ],
            'customer_note' => 'Call before delivery',
        ]);

        $item = new OrderItem([
            'product_name' => 'Test Product',
            'variant_name' => 'Blue',
            'quantity' => 2,
        ]);

        $order->setRelation('items', new Collection([$item]));

        $shipment = new CourierShipment([
            'cod_amount' => 500,
            'delivery_charge' => 60,
        ]);
        $shipment->setRelation('order', $order);
        $shipment->setRelation('courierProvider', $provider);

        $result = (new SteadfastCourierGateway(new SteadfastApiClient))
            ->book($shipment, 'idempotency-key');

        $this->assertSame('CONS-123', $result['consignment_id']);
        $this->assertSame('TRK-123', $result['tracking_code']);

        Http::assertSent(function ($request): bool {
            return $request->url()
                === 'https://portal.packzy.com/api/v1/create_order'
                && $request->header('Api-Key')[0] === 'test-api-key'
                && $request['invoice'] === 'ORD-TEST-1'
                && $request['recipient_address']
                    === '12 Test Road, Dhaka, Dhaka';
        });
    }
}
