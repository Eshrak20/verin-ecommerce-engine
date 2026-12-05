<?php

namespace App\Services\Fraud\Contracts;

use App\Models\FraudProvider;
use App\Models\Order;

interface FraudCheckProvider
{
    /**
     * Return normalized provider results.
     *
     * Expected:
     * [
     *     'score' => 0-100,
     *     'score_type' => 'fraud_risk' or 'delivery_success',
     *     'provider_reference' => '...',
     *     'result' => [...],
     * ]
     */
    public function check(Order $order, FraudProvider $provider): array;

    public function testConnection(FraudProvider $provider): void;
}
