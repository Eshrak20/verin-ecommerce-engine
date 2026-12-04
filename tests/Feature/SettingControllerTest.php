<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_api_returns_saved_settings_with_image_urls(): void
    {
        Setting::query()->create([
            'company_name' => 'Ecommerce Engine',
            'short_description' => 'Commerce platform settings.',
            'copyright_text' => 'Copyright 2026 Ecommerce Engine.',
            'addresses' => [
                [
                    'address' => 'Dhaka, Bangladesh',
                    'map_url' => 'https://maps.example.com/dhaka',
                ],
            ],
            'phones' => [
                ['phone' => '+8801700000000'],
            ],
            'emails' => [
                ['email' => 'support@example.com'],
            ],
            'social_links' => [
                [
                    'platform' => 'Facebook',
                    'url' => 'https://facebook.com/example',
                    'icon' => 'facebook',
                ],
            ],
            'download_options' => [
                [
                    'image' => 'settings/download-options/app-store.png',
                    'url' => 'https://example.com/app-store',
                ],
            ],
            'logos' => [
                'light_theme' => 'settings/logos/light.png',
                'dark_theme' => 'settings/logos/dark.png',
                'favicon' => 'settings/logos/favicon.png',
            ],
        ]);

        $response = $this->getJson('/api/v1/settings', [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.company_name', 'Ecommerce Engine')
            ->assertJsonPath('data.addresses.0.address', 'Dhaka, Bangladesh')
            ->assertJsonPath('data.phones.0.phone', '+8801700000000')
            ->assertJsonPath('data.emails.0.email', 'support@example.com')
            ->assertJsonPath('data.social_links.0.icon', 'facebook')
            ->assertJsonPath('data.download_options.0.image', '/storage/settings/download-options/app-store.png')
            ->assertJsonPath('data.logo.light_theme', '/storage/settings/logos/light.png')
            ->assertJsonPath('data.logo.dark_theme', '/storage/settings/logos/dark.png')
            ->assertJsonPath('data.logo.favicon', '/storage/settings/logos/favicon.png');
    }

    public function test_settings_api_returns_empty_defaults_when_settings_are_missing(): void
    {
        $response = $this->getJson('/api/v1/settings', [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.company_name', null)
            ->assertJsonPath('data.addresses', [])
            ->assertJsonPath('data.phones', [])
            ->assertJsonPath('data.emails', [])
            ->assertJsonPath('data.social_links', [])
            ->assertJsonPath('data.download_options', [])
            ->assertJsonPath('data.logo.light_theme', null)
            ->assertJsonPath('data.logo.dark_theme', null)
            ->assertJsonPath('data.logo.favicon', null);
    }
}
