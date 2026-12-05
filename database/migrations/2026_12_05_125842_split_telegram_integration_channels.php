<?php

use App\Models\IntegrationSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $source = IntegrationSetting::query()->where('key', 'telegram')->first()
            ?? IntegrationSetting::query()->where('key', 'notifications')->first();

        if (! $source) {
            return;
        }

        foreach (['telegram_orders', 'telegram_store'] as $key) {
            if (IntegrationSetting::query()->where('key', $key)->exists()) {
                continue;
            }

            IntegrationSetting::query()->create([
                'key' => $key,
                'credentials' => $source->credentials ?? [],
                'settings' => $source->settings ?? [],
                'is_enabled' => $source->is_enabled,
            ]);
        }

        if ($source->key === 'telegram') {
            $source->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        IntegrationSetting::query()->whereIn('key', ['telegram_orders', 'telegram_store'])->delete();
    }
};
