<?php

namespace App\Services\Fraud\Drivers;

use App\Models\FraudProvider;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FraudBdApiClient
{
    private const BASE_URL = 'https://fraudbd.com';

    public function check(FraudProvider $provider, string $phoneNumber): array
    {
        $path = $this->isSandbox($provider)
            ? '/api/sandbox/check-courier-info'
            : '/api/check-courier-info';

        return (array) $this->request($provider, $path, [
            'phone_number' => $phoneNumber,
        ])->json();
    }

    public function testConnection(FraudProvider $provider): void
    {
        $path = $this->isSandbox($provider)
            ? '/api/sandbox/check-api-connection'
            : '/api/check-courier-info';

        $payload = $this->isSandbox($provider)
            ? []
            : ['phone_number' => '01712345678'];

        $this->request($provider, $path, $payload);
    }

    private function request(
        FraudProvider $provider,
        string $path,
        array $payload,
    ): Response {
        $apiKey = $provider->credentials['api_key'] ?? null;

        if (! filled($apiKey)) {
            throw new RuntimeException('FraudBD API key is required.');
        }

        try {
            $response = Http::baseUrl(self::BASE_URL)
                ->acceptJson()
                ->asJson()
                ->withHeader('api_key', $apiKey)
                ->connectTimeout(5)
                ->timeout(20)
                ->post($path, $payload);
        } catch (ConnectionException) {
            throw new RuntimeException(
                'Could not connect to FraudBD. Check network connectivity.'
            );
        }

        if ($response->status() === 401 || $response->status() === 403) {
            throw new RuntimeException('FraudBD rejected the API key.');
        }

        if ($response->status() === 429) {
            throw new RuntimeException('FraudBD rate limit reached.');
        }

        if (! $response->successful() || $response->json('status') === false) {
            throw new RuntimeException(
                'FraudBD error: '.str($response->json('message', 'Unknown provider error'))
                    ->limit(300)
                    ->toString()
            );
        }

        return $response;
    }

    private function isSandbox(FraudProvider $provider): bool
    {
        return (bool) ($provider->settings['sandbox'] ?? true);
    }
}
