<?php

namespace Database\Seeders;

use App\Models\AdvertisementPopup;
use Illuminate\Database\Seeder;

class AdvertisementPopupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdvertisementPopup::factory()->inactive()->create([
            'title' => 'Sample Advertisement Popup',
            'url' => 'https://example.com',
        ]);
    }
}
