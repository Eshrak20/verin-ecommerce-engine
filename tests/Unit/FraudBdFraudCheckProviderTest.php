<?php

namespace Tests\Unit;

use App\Models\FraudProvider;
use App\Models\Order;
use App\Services\Fraud\Drivers\FraudBdApiClient;
use App\Services\Fraud\Drivers\FraudBdFraudCheckProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FraudBdFraudCheckProviderTest extends TestCase
{
    public function test_it_normalizes_fraudbd_delivery_results(): void
    {
        Http::fake([
            'https://fraudbd.com/api/sandbox/check-courier-info' => Http::response([
                'status' => true,
                'data' => [
                    'totalSummary' => [
                        'total' => 10,
                        'success' => 8,
                        'cancel' => 2,
                        'successRate' => 80,
                    ],
                ],
            ]),
        ]);

        $provider = new FraudProvider([
            'code' => 'fraudbd',
            'credentials' => ['api_key' => 'test-api-key'],
            'settings' => ['sandbox' => true],
        ]);

        $result = (new FraudBdFraudCheckProvider(new FraudBdApiClient))
            ->check(new Order(['customer_phone' => '01712345678']), $provider);

        $this->assertSame(80.0, $result['score']);
        $this->assertSame('delivery_success', $result['score_type']);
        $this->assertSame(8, $result['delivered_count']);
        $this->assertSame(2, $result['returned_count']);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://fraudbd.com/api/sandbox/check-courier-info'
                && $request->header('api_key')[0] === 'test-api-key'
                && $request['phone_number'] === '01712345678';
        });
    }
}
