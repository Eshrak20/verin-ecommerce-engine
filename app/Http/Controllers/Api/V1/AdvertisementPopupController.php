<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AdvertisementPopup;
use Illuminate\Http\JsonResponse;

class AdvertisementPopupController extends Controller
{
    public function index(): JsonResponse
    {
        $advertisementPopup = AdvertisementPopup::query()
            ->where('is_active', true)
            ->latest()
            ->orderByDesc('id')
            ->first();

        return $this->response(
            true,
            'Advertisement popup retrieved successfully.',
            200,
            $advertisementPopup
        );
    }
}
