<?php

namespace App\Services\Fraud\Drivers;

use App\Models\FraudProvider;
use App\Models\Order;
use App\Services\Fraud\Contracts\FraudCheckProvider;
use RuntimeException;

class FraudBdFraudCheckProvider implements FraudCheckProvider
{
    public function __construct(private FraudBdApiClient $client) {}

    public function check(Order $order, FraudProvider $provider): array
    {
        if (! filled($order->customer_phone)) {
            throw new RuntimeException('The order does not have a customer phone number.');
        }

        $payload = $this->client->check($provider, $order->customer_phone);
        $summary = (array) data_get($payload, 'data.totalSummary', []);
        $successRate = (float) ($summary['successRate'] ?? 0);

        return [
            'score' => max(0, min(100, $successRate)),
            'score_type' => 'delivery_success',
            'delivered_count' => isset($summary['success'])
                ? (int) $summary['success']
                : null,
            'returned_count' => isset($summary['cancel'])
                ? (int) $summary['cancel']
                : null,
            'result' => $payload,
        ];
    }

    public function testConnection(FraudProvider $provider): void
    {
        $this->client->testConnection($provider);
    }
}
