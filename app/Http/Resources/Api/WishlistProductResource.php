<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
                    : Storage::disk('public')->url($path),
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
