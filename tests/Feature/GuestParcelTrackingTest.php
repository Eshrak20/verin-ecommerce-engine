<?php

namespace Tests\Feature;

use App\Enums\Delivery\CourierShipmentStatus;
use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\CourierProvider;
use App\Models\CourierShipment;
use App\Models\Order;
use App\Services\Delivery\ParcelTrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class GuestParcelTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_track_an_order_with_its_phone_number(): void
    {
        [$order, $shipment] = $this->createOrder();
        $tracking = Mockery::mock(ParcelTrackingService::class);
        $tracking->shouldReceive('refresh')->once()->with(Mockery::on(
            fn (CourierShipment $candidate): bool => $candidate->is($shipment),
        ));
        $this->app->instance(ParcelTrackingService::class, $tracking);

        $this->postJson('/api/v1/orders/track', [
            'order_number' => $order->order_number,
            'phone' => $order->customer_phone,
        ], $this->apiHeaders())
            ->assertOk()
            ->assertJsonPath('data.order_number', $order->order_number)
            ->assertJsonPath('data.parcels.0.tracking_code', 'TRK-123');
    }

    public function test_guest_can_track_an_order_with_its_email_address(): void
    {
        [$order] = $this->createOrder();

        $this->postJson('/api/v1/orders/track', [
            'order_number' => $order->order_number,
            'email' => strtoupper($order->customer_email),
        ], $this->apiHeaders())
            ->assertOk()
            ->assertJsonPath('data.order_id', $order->id);
    }

    public function test_guest_cannot_track_an_order_with_wrong_contact_details(): void
    {
        [$order] = $this->createOrder();

        $this->postJson('/api/v1/orders/track', [
            'order_number' => $order->order_number,
            'phone' => '01800000000',
        ], $this->apiHeaders())
            ->assertNotFound();
    }

    /**
     * @return array{0: Order, 1: CourierShipment}
     */
    private function createOrder(): array
    {
        $order = Order::query()->create([
            'order_number' => 'ORD-20261205-0001',
            'customer_name' => 'Guest Customer',
            'customer_phone' => '01700000000',
            'customer_email' => 'guest@example.com',
            'shipping_address' => [
                'address' => 'Dhaka',
                'city' => 'Dhaka',
                'district' => 'Dhaka',
            ],
            'status' => OrderStatus::SHIPPED,
            'payment_method' => PaymentMethod::COD,
            'payment_status' => PaymentStatus::UNPAID,
            'subtotal' => 1000,
            'total_amount' => 1050,
            'currency' => 'BDT',
            'delivery_area' => 'inside_dhaka',
        ]);

        $provider = CourierProvider::query()->create([
            'name' => 'Test Courier',
            'code' => 'test',
        ]);

        $shipment = CourierShipment::query()->create([
            'order_id' => $order->id,
            'courier_provider_id' => $provider->id,
            'status' => CourierShipmentStatus::IN_TRANSIT,
            'tracking_code' => 'TRK-123',
            'idempotency_key' => 'test-'.$order->id,
        ]);

        return [$order, $shipment];
    }

    private function apiHeaders(): array
    {
        return ['api_token' => config('services.api.token')];
    }
}
