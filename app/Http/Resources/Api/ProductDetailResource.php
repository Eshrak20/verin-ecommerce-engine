<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'is_featured' => (bool) $this->is_featured,
            'status' => $this->status,

            'category' => $this->category ? [
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,

            'sub_category' => $this->subCategory ? [
                'name' => $this->subCategory->name,
                'slug' => $this->subCategory->slug,
            ] : null,

            'brand' => $this->brand ? [
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ] : null,

            'variants' => $this->variants
                ->map(fn ($variant) => [
                    'sku' => $variant->sku,
                    'price' => (float) $variant->price,
                    'sale_price' => $variant->sale_price !== null
                        ? (float) $variant->sale_price
                        : null,
                    'stock' => $variant->stock,
                    'status' => $variant->status,

                    'images' => $variant->images
                        ->pluck('image_url')
                        ->values()
                        ->all(),

                    'videos' => $variant->videos
                        ->pluck('video_url')
                        ->values()
                        ->all(),

                    'attributes' => $variant->attributeValues
                        ->map(fn ($value) => [
                            'id' => $value->attribute_id,
                            'name' => $value->attribute?->name,
                            'value_id' => $value->id,
                            'value' => $value->value,
                        ])
                        ->values()
                        ->all(),
                ])
                ->values()
                ->all(),
        ];
    }
}
