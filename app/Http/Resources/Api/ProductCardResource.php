<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $variant = $this->variants->first();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'is_featured' => (bool) $this->is_featured,
            'is_active' => (bool) $this->is_active,

            'category' => $this->category?->name,
            'sub_category' => $this->subCategory?->name,
            'brand' => $this->brand?->name,

            'variant' => $variant ? [
                'sku' => $variant->sku,
                'price' => (float) $variant->price,
                'sale_price' => $variant->sale_price !== null
                    ? (float) $variant->sale_price
                    : null,

                'images' => collect($variant->images ?? [])
                    ->map(function ($image) {
                        if (is_string($image)) {
                            return $image;
                        }

                        return $image['image_url'] ?? $image['url'] ?? null;
                    })
                    ->filter()
                    ->take(2)
                    ->values()
                    ->all(),
            ] : null,
        ];
    }
}
