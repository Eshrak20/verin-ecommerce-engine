<?php

namespace App\Services\Integration;

use App\Models\IntegrationSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IntegrationSettingsService
{
    public const MANUAL_PAYMENT_PROVIDERS = [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
    ];

    public function setCheckoutPaymentMethods(bool $sslcommerz, bool $manual): void
    {
        IntegrationSetting::query()->upsert([
            ['key' => 'sslcommerz', 'is_enabled' => $sslcommerz],
            ['key' => 'manual_payment', 'is_enabled' => $manual],
        ], ['key'], ['is_enabled']);
    }

    public function manualPaymentEnabled(): bool
    {
        return $this->enabled('manual_payment');
    }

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
        if (in_array($key, ['sslcommerz', 'manual_payment'], true)) {
            return IntegrationSetting::query()->where('key', $key)->first();
        }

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

        if (in_array($key, ['firebase', 'notifications'], true)) {
            Cache::forget('firebase.notifications.access_token');
        }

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
        return $this->credentials('sslcommerz')['store_id']
            ?? config('services.sslcommerz.store_id');
    }

    public function sslcommerzStorePassword(): ?string
    {
        return $this->credentials('sslcommerz')['store_password']
            ?? config('services.sslcommerz.store_password');
    }

    public function sslcommerzSandbox(): bool
    {
        $record = $this->get('sslcommerz');

        return $record
            ? (bool) ($record->settings['sandbox'] ?? config('services.sslcommerz.sandbox', true))
            : (bool) config('services.sslcommerz.sandbox', true);
    }

    public function notificationCredentials(): array
    {
        return array_merge(
            $this->credentials('notifications'),
            $this->credentials('firebase'),
            $this->credentials('telegram'),
        );
    }

    public function notificationSettings(): array
    {
        return array_merge(
            $this->settings('notifications'),
            $this->settings('firebase'),
            $this->settings('telegram'),
        );
    }

    public function notificationsEnabled(): bool
    {
        return $this->enabled('notifications')
            || $this->enabled('firebase')
            || $this->enabled('telegram');
    }

    public function firebaseNotificationsEnabled(): bool
    {
        return $this->enabled('firebase') || $this->enabled('notifications');
    }

    public function telegramNotificationsEnabled(): bool
    {
        return $this->telegramEnabled();
    }

    public function telegramCredentials(?string $channel = null): array
    {
        return $this->credentials($this->telegramKey($channel));
    }

    public function telegramSettings(?string $channel = null): array
    {
        return $this->settings($this->telegramKey($channel));
    }

    public function telegramEnabled(?string $channel = null): bool
    {
        $key = $this->telegramKey($channel);

        if ($this->get($key) !== null) {
            return $this->enabled($key);
        }

        return $this->enabled('telegram') || $this->enabled('notifications');
    }

    private function telegramKey(?string $channel): string
    {
        return match ($channel) {
            'orders' => 'telegram_orders',
            'inventory', 'store' => 'telegram_inventory',
            'system' => 'telegram_system',
            default => 'telegram',
        };
    }
}
