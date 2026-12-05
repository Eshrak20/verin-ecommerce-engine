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
        $store = IntegrationSetting::query()->where('key', 'telegram_store')->first();

        if ($store && ! IntegrationSetting::query()->where('key', 'telegram_inventory')->exists()) {
            $store->key = 'telegram_inventory';
            $store->save();
        }

        if (! IntegrationSetting::query()->where('key', 'telegram_system')->exists()) {
            IntegrationSetting::query()->create([
                'key' => 'telegram_system',
                'credentials' => [],
                'settings' => [],
                'is_enabled' => false,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        IntegrationSetting::query()->where('key', 'telegram_system')->delete();

        $inventory = IntegrationSetting::query()->where('key', 'telegram_inventory')->first();
        if ($inventory) {
            $inventory->key = 'telegram_store';
            $inventory->save();
        }
    }
};
