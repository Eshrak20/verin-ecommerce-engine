<?php

use App\Models\IntegrationSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $legacy = IntegrationSetting::query()->where('key', 'notifications')->first();

        if (! $legacy) {
            return;
        }

        $credentials = $legacy->credentials ?? [];
        $settings = $legacy->settings ?? [];

        $firebaseCredentials = array_filter([
            'firebase_api_key' => $credentials['firebase_api_key'] ?? null,
            'firebase_project_id' => $credentials['firebase_project_id'] ?? null,
            'firebase_messaging_sender_id' => $credentials['firebase_messaging_sender_id'] ?? null,
            'firebase_app_id' => $credentials['firebase_app_id'] ?? null,
            'firebase_vapid_public_key' => $credentials['firebase_vapid_public_key'] ?? null,
            'firebase_service_account_path' => $credentials['firebase_service_account_path'] ?? null,
        ], fn (mixed $value): bool => filled($value));

        $telegramCredentials = array_filter([
            'telegram_bot_token' => $credentials['telegram_bot_token'] ?? null,
        ], fn (mixed $value): bool => filled($value));

        if (! IntegrationSetting::query()->where('key', 'firebase')->exists()) {
            IntegrationSetting::query()->create([
                'key' => 'firebase',
                'credentials' => $firebaseCredentials,
                'settings' => array_filter([
                    'firebase_auth_domain' => $settings['firebase_auth_domain'] ?? null,
                    'firebase_storage_bucket' => $settings['firebase_storage_bucket'] ?? null,
                ], fn (mixed $value): bool => filled($value)),
                'is_enabled' => $legacy->is_enabled,
            ]);
        }

        if (! IntegrationSetting::query()->where('key', 'telegram')->exists()) {
            IntegrationSetting::query()->create([
                'key' => 'telegram',
                'credentials' => $telegramCredentials,
                'settings' => array_filter([
                    'telegram_chat_ids' => $settings['telegram_chat_ids'] ?? null,
                ], fn (mixed $value): bool => filled($value)),
                'is_enabled' => $legacy->is_enabled,
            ]);
        }

        $legacy->delete();
    }

    public function down(): void
    {
        IntegrationSetting::query()->whereIn('key', ['firebase', 'telegram'])->delete();
    }
};
