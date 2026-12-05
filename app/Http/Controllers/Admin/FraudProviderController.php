<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FraudProvider;
use App\Services\Fraud\FraudCheckProviderResolver;
use Throwable;

class FraudProviderController extends Controller
{
    /** @return array{connected: bool, message: string} */
    public function testConnection(FraudProvider $provider): array
    {
        try {
            app(FraudCheckProviderResolver::class)
                ->resolve($provider)
                ->testConnection($provider);

            $provider->forceFill([
                'connection_status' => 'connected',
                'last_checked_at' => now(),
                'last_error' => null,
                'is_available' => true,
            ])->save();

            return [
                'connected' => true,
                'message' => 'Fraud API connection successful.',
            ];
        } catch (Throwable $exception) {
            report($exception);
            $provider->forceFill([
                'connection_status' => 'failed',
                'last_checked_at' => now(),
                'last_error' => $exception->getMessage(),
                'is_available' => false,
            ])->save();

            return [
                'connected' => false,
                'message' => $exception->getMessage(),
            ];
        }
    }
}
