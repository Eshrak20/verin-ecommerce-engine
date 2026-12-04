<?php

namespace App\Services\Product;

use App\Helpers\ProductFormatter;
use App\Models\Product;
use App\Services\StockService;

class ProductDetailsService
{
    public function __construct(
        private readonly ProductFormatter $formatter,
    ) {
    }

    public function getBySlug(string $slug): ?array
    {
        $now = now();

        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category',
                'subCategory',
                'brand',

                // Delivery charge information
                'deliveryCharge:id,name,inside_dhaka_charge,outside_dhaka_charge,is_active',

                'variants' => function ($query) use ($now) {
                    $query
                        ->where('status', true)
                        ->with([
                            'unit:id,name,code,symbol,allow_decimal,decimal_places',
                            'attributeValues.attribute',
                            'attributeValues.unit:id,name,code,symbol',
                            'inventory',
                            'productColorGallery',

                            'flashSales' => function ($saleQuery) use ($now) {
                                $saleQuery
                                    ->where('is_active', true)
                                    ->where('starts_at', '<=', $now)
                                    ->where('ends_at', '>', $now);
                            },
                        ])
                        ->orderBy('id');
                },
            ])
            ->first();

        if (!$product || $product->variants->isEmpty()) {
            return null;
        }

        $variants = $product->variants
            ->map(
                fn($variant) => $this->formatter
                    ->formatVariantDetails(
                        $variant,
                        app(StockService::class),
                    ),
            )
            ->values();

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'short_description' => $product->short_description,
            'description' => $product->description,
            'category_name' => $product->category?->name,
            'subcategory_name' => $product->subCategory?->name,
            'brand_name' => $product->brand?->name,

            // Delivery charge information
            'delivery_charge' => $product->deliveryCharge
                ? [
                    'id' => $product->deliveryCharge->id,
                    'name' => $product->deliveryCharge->name,
                    'inside_dhaka_charge' => (float) $product->deliveryCharge->inside_dhaka_charge,
                    'outside_dhaka_charge' => (float) $product->deliveryCharge->outside_dhaka_charge,
                ]
                : null,

            'variants' => $variants->all(),
        ];
    }
}
