<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductSearchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $variant = $this->variants->first();

        $variantData = $variant?->toArray();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $variant?->sku,
            'image' => $variantData['images'][0] ?? null,

            'category' => $this->category?->slug,
            'subcategory' => $this->subcategory?->slug,
            'brand' => $this->brand?->slug,
        ];
    }
}