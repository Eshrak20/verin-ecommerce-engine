<?php

namespace App\Services\Integration;

use App\Models\IntegrationSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IntegrationSettingsService
{
    /**
     * Use a new cache key version to avoid reading old serialized models.
     */
    private function cacheKey(string $key): string
    {
        return "integration-settings.v2.{$key}";
    }

    /**
     * Retrieve integration settings.
     *
     * Cache raw database attributes instead of Eloquent models.
     */
    public function get(string $key): ?IntegrationSetting
    {
        $attributes = Cache::remember(
            $this->cacheKey($key),
            now()->addMinutes(5),
            fn () => IntegrationSetting::query()
                ->where('key', $key)
                ->first()
                ?->getAttributes()
        );

        if (! is_array($attributes)) {
            return null;
        }

        return IntegrationSetting::hydrate([
            $attributes,
        ])->first();
    }

    public function credentials(string $key): array
    {
        return $this->get($key)?->credentials ?? [];
    }

    public function settings(string $key): array
    {
        return $this->get($key)?->settings ?? [];
    }

    public function enabled(string $key): bool
    {
        return (bool) ($this->get($key)?->is_enabled ?? false);
    }

    public function save(
        string $key,
        array $credentials,
        array $settings,
        bool $enabled,
    ): IntegrationSetting {
        $record = DB::transaction(function () use (
            $key,
            $credentials,
            $settings,
            $enabled,
        ) {
            $record = IntegrationSetting::query()
                ->firstOrNew(['key' => $key]);

            $record->credentials = $credentials;
            $record->settings = $settings;
            $record->is_enabled = $enabled;

            // Changing credentials invalidates previous test results.
            $record->connection_status = 'unknown';
            $record->last_checked_at = null;
            $record->last_error = null;

            $record->save();

            return $record;
        });

        Cache::forget($this->cacheKey($key));

        return $record;
    }

    public function markChecked(
        string $key,
        bool $success,
        ?string $error = null,
    ): void {
        $record = IntegrationSetting::query()
            ->where('key', $key)
            ->first();

        if (! $record) {
            throw new RuntimeException(
                "Integration [{$key}] has not been configured."
            );
        }

        $record->forceFill([
            'connection_status' => $success ? 'connected' : 'failed',
            'last_checked_at' => now(),
            'last_error' => $success ? null : $error,
        ])->save();

        Cache::forget($this->cacheKey($key));
    }

    public function sslcommerzEnabled(): bool
    {
        $record = $this->get('sslcommerz');

        return $record
            ? (bool) $record->is_enabled
            : filled(config('services.sslcommerz.store_id'))
                && filled(config('services.sslcommerz.store_password'));
    }

    public function sslcommerzStoreId(): ?string
    {
        $record = $this->get('sslcommerz');

        if ($record) {
            return $record->is_enabled
                ? ($record->credentials['store_id'] ?? null)
                : null;
        }

        return config('services.sslcommerz.store_id');
    }

    public function sslcommerzStorePassword(): ?string
    {
        $record = $this->get('sslcommerz');

        if ($record) {
            return $record->is_enabled
                ? ($record->credentials['store_password'] ?? null)
                : null;
        }

        return config('services.sslcommerz.store_password');
    }

    public function sslcommerzSandbox(): bool
    {
        $record = $this->get('sslcommerz');

        return $record
            ? (bool) ($record->settings['sandbox'] ?? true)
            : (bool) config('services.sslcommerz.sandbox', true);
    }
}
