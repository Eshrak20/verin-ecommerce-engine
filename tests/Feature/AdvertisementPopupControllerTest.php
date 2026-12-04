<?php

namespace Tests\Feature;

use App\Models\AdvertisementPopup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvertisementPopupControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_only_the_latest_active_popup_with_image_url_and_seconds(): void
    {
        $this->freezeTime();
        AdvertisementPopup::factory()->create(['created_at' => now()->subDay()]);
        $latest = AdvertisementPopup::factory()->create([
            'title' => 'Latest offer',
            'image' => 'advertisement-popups/offer.jpg',
            'url' => 'https://example.com/offer',
            'start_delay' => 5,
            'stay_delay' => 15,
        ]);
        AdvertisementPopup::factory()->inactive()->create(['created_at' => now()->addDay()]);

        $response = $this->getJson('/api/v1/advertisement-popup', [
            'api_token' => config('services.api.token'),
        ]);

        $response->assertOk()->assertExactJson([
            'success' => true,
            'message' => 'Advertisement popup retrieved successfully.',
            'code' => 200,
            'data' => [
                'id' => $latest->id,
                'title' => 'Latest offer',
                'image' => '/storage/advertisement-popups/offer.jpg',
                'url' => 'https://example.com/offer',
                'start_delay' => 5,
                'stay_delay' => 15,
                'is_active' => true,
            ],
        ]);
    }

    public function test_returns_latest_created_popup_even_if_an_older_popup_has_a_higher_id(): void
    {
        $this->freezeTime();
        $latest = AdvertisementPopup::factory()->create();
        AdvertisementPopup::factory()->create(['created_at' => now()->subDay()]);

        $response = $this->getJson('/api/v1/advertisement-popup', [
            'api_token' => config('services.api.token'),
        ]);

        $response->assertOk()->assertJsonPath('data.id', $latest->id);
    }

    public function test_returns_highest_id_when_active_popups_have_the_same_creation_time(): void
    {
        $this->freezeTime();
        AdvertisementPopup::factory()->create();
        $latest = AdvertisementPopup::factory()->create();

        $response = $this->getJson('/api/v1/advertisement-popup', [
            'api_token' => config('services.api.token'),
        ]);

        $response->assertOk()->assertJsonPath('data.id', $latest->id);
    }

    public function test_returns_null_when_no_popups_exist(): void
    {
        $response = $this->getJson('/api/v1/advertisement-popup', [
            'api_token' => config('services.api.token'),
        ]);

        $response->assertOk()->assertJsonPath('success', true)->assertJsonPath('data', null);
    }

    public function test_returns_null_when_all_popups_are_inactive(): void
    {
        AdvertisementPopup::factory()->inactive()->create();

        $response = $this->getJson('/api/v1/advertisement-popup', [
            'api_token' => config('services.api.token'),
        ]);

        $response->assertOk()->assertJsonPath('data', null);
    }

    public function test_returns_401_without_an_api_token(): void
    {
        $response = $this->getJson('/api/v1/advertisement-popup');

        $response->assertUnauthorized()->assertJsonPath('success', false);
    }
}
