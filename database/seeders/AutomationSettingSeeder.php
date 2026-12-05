<?php

namespace Database\Seeders;

use App\Enums\AutomationMode;
use App\Models\AutomationSetting;
use Illuminate\Database\Seeder;

class AutomationSettingSeeder extends Seeder
{
    public function run(): void
    {
        AutomationSetting::firstOrCreate(
            ['scope' => 'global'],
            [
                'mode' => AutomationMode::MANUAL,
                'fraud_mode' => 'manual',
                'courier_mode' => 'manual',
                'auto_fraud_check' => true,
                'auto_confirm_orders' => true,
                'auto_book_courier' => true,
                'fraud_review_threshold' => 40,
                'auto_fallback_enabled' => false,
            ],
        );
    }
}
