<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        $setting = Setting::query()->latest('id')->first();

        return $this->response(
            true,
            'Settings data retrieved successfully.',
            200,
            $this->formatSettings($setting)
        );
    }

    private function formatSettings(?Setting $setting): array
    {
        $data = $setting?->toArray() ?? [];
        $logos = $data['logos'] ?? [];

        return [
            'id' => $data['id'] ?? null,
            'company_name' => $data['company_name'] ?? null,
            'short_description' => $data['short_description'] ?? null,
            'copyright_text' => $data['copyright_text'] ?? null,
            'addresses' => $data['addresses'] ?? [],
            'phones' => $data['phones'] ?? [],
            'emails' => $data['emails'] ?? [],
            'social_links' => $data['social_links'] ?? [],
            'download_options' => $data['download_options'] ?? [],
            'logo' => [
                'light_theme' => $logos['light_theme'] ?? null,
                'dark_theme' => $logos['dark_theme'] ?? null,
                'favicon' => $logos['favicon'] ?? null,
            ],
        ];
    }
}
