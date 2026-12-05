<?php

namespace App\Services\Delivery\Drivers;

use App\Models\CourierProvider;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SteadfastApiClient
{
    private const BASE_URL = 'https://portal.packzy.com/api/v1';

    public function createOrder(CourierProvider $provider, array $payload): array
    {
        return (array) $this->request(
            $provider,
            'post',
            '/create_order',
            $payload,
        )->json();
    }

    public function findByConsignmentId(
        CourierProvider $provider,
        string $consignmentId,
    ): array {
        return (array) $this->request(
            $provider,
            'get',
            '/status_by_cid/'.urlencode($consignmentId),
            [],
            true,
        )->json();
    }

    public function findByTrackingCode(
        CourierProvider $provider,
        string $trackingCode,
    ): array {
        return (array) $this->request(
            $provider,
            'get',
            '/status_by_trackingcode/'.urlencode($trackingCode),
            [],
            true,
        )->json();
    }

    public function findByInvoice(
        CourierProvider $provider,
        string $invoice,
    ): array {
        return (array) $this->request(
            $provider,
            'get',
            '/status_by_invoice/'.urlencode($invoice),
            [],
            true,
        )->json();
    }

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

        $this->request($provider, 'get', '/get_balance');
    }

    private function request(
        CourierProvider $provider,
        string $method,
        string $uri,
        array $payload = [],
        bool $allowNotFound = false,
    ): Response {
        $credentials = $provider->credentials ?? [];
        $apiKey = $credentials['api_key'] ?? null;
        $secretKey = $credentials['secret_key'] ?? null;

        if (! filled($apiKey) || ! filled($secretKey)) {
            throw new RuntimeException(
                'Both Steadfast API credentials are required.'
            );
        }

        try {
            $request = Http::baseUrl(self::BASE_URL)
                ->acceptJson()
                ->withHeaders([
                    'Api-Key' => $apiKey,
                    'Secret-Key' => $secretKey,
                ])
                ->connectTimeout(5)
                ->timeout(30);

            $response = $method === 'post'
                ? $request->post($uri, $payload)
                : $request->get($uri, $payload);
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

        if ($allowNotFound && $response->status() === 404) {
            return $response;
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                "Steadfast returned HTTP {$response->status()}: "
                .str($response->json('message', 'Unknown provider error'))
                    ->limit(300)
                    ->toString()
            );
        }

        return $response;
    }
}
