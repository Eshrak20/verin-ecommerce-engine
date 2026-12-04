<?php

namespace App\Services\Delivery\Drivers;

use App\Models\CourierProvider;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SteadfastApiClient
{
    private const BASE_URL = 'https://portal.packzy.com/api/v1';

    public function testCredentials(CourierProvider $provider): void
    {
        $credentials = $provider->credentials ?? [];

        $apiKey = $credentials['api_key'] ?? null;
        $secretKey = $credentials['secret_key'] ?? null;

        if (! filled($apiKey) || ! filled($secretKey)) {
            throw new RuntimeException(
                'Both Steadfast API credentials are required.'
            );
        }

        try {
            $response = Http::baseUrl(self::BASE_URL)
                ->acceptJson()
                ->withHeaders([
                    'Api-Key' => $apiKey,
                    'Secret-Key' => $secretKey,
                ])
                ->connectTimeout(5)
                ->timeout(15)
                ->get('/get_balance');
        } catch (ConnectionException) {
            throw new RuntimeException(
                'Could not connect to Steadfast. Check network connectivity.'
            );
        }

        if ($response->status() === 401) {
            throw new RuntimeException(
                'Steadfast rejected the credentials. Verify both keys.'
            );
        }

        if ($response->status() === 403) {
            throw new RuntimeException(
                'Steadfast denied access. Check account status and verification.'
            );
        }

        if ($response->status() === 429) {
            throw new RuntimeException(
                'Steadfast rate limit reached. Wait before trying again.'
            );
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                "Steadfast returned HTTP {$response->status()}."
            );
        }
    }
}