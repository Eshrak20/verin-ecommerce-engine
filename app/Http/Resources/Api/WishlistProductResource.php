<?php

namespace App\Http\Resources\Api;

use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class WishlistProductResource extends ProductCardResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $product = parent::toArray($request);

        if ($product['variant'] !== null) {
            $product['variant']['images'] = array_map(
                fn (string $path): string => str_starts_with($path, 'https://') || str_starts_with($path, 'http://')
                    ? $path
                    : app(CloudinaryService::class)->url($path),
                $product['variant']['images'],
            );
        }

        return [
            ...$product,
            'is_wishlisted' => true,
            'is_available' => $this->is_active && $this->variants->isNotEmpty(),
            'wishlisted_at' => $this->pivot->created_at?->toISOString(),
        ];
    }
}
