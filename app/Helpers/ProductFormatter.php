<?php

namespace App\Helpers;

use App\Models\Product;
use App\Models\Variant;
use App\Services\StockService;
use Illuminate\Support\Facades\Storage;

class ProductFormatter
{
    public function __construct(
        private readonly StockService $stockService,
    ) {
    }

    public function formatProductCard(
        Product $product,
        bool $flashSaleOnly = false,
    ): ?array {
        $variant = $flashSaleOnly
            ? $product->variants->first(
                fn(Variant $variant) => $variant->flashSales->isNotEmpty(),
            )
            : $product->variants->first();

        if (!$variant) {
            return null;
        }

        $flashSale = $variant->flashSales->first();
        $sellingPrice = $this->getSellingPrice($variant, $flashSale);
        $images = $this->formatImages($variant);

        $availableStock = $this->stockService
            ->getAvailableStock($variant);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'image' => $images[0] ?? null,

            'category_name' => $product->category?->name,
            'subcategory_name' => $product->subCategory?->name,
            'brand_name' => $product->brand?->name,

            'sku' => $variant->sku,
            'unit' => $variant->unit?->symbol,

            'price' => $this->toFloat($variant->price),
            'regular_sale_price' => $this->toFloat($variant->sale_price),
            'sale_price' => $this->toFloat($sellingPrice),

            'available_stock' => $availableStock,
            'in_stock' => $availableStock > 0,

            'discount_percentage' => DiscountCalculator::percentage(
                $variant->price,
                $sellingPrice,
            ),

            'delivery_charge' => $product->deliveryCharge
                ? [
                    'id' => $product->deliveryCharge->id,
                    'name' => $product->deliveryCharge->name,
                    'inside_dhaka_charge' => (float) $product->deliveryCharge->inside_dhaka_charge,
                    'outside_dhaka_charge' => (float) $product->deliveryCharge->outside_dhaka_charge,
                ]
                : null,

            ...$this->formatFlashSale($flashSale),
        ];
    }

    public function formatVariantDetails(Variant $variant): array
    {
        $flashSale = $variant->flashSales->first();
        $sellingPrice = $this->getSellingPrice($variant, $flashSale);
        $unit = $variant->unit;

        $availableStock = $this->stockService
            ->getAvailableStock($variant);

        return [
            'id' => $variant->id,
            'sku' => $variant->sku,

            'unit' => $unit?->symbol,
            'allow_decimal' => (bool) ($unit?->allow_decimal ?? false),
            'decimal_places' => (int) ($unit?->decimal_places ?? 0),

            'minimum_sale_quantity' => $this->toFloat(
                $variant->minimum_sale_quantity,
            ),

            'sale_quantity_increment' => $this->toFloat(
                $variant->sale_quantity_increment,
            ),

            'reserved_stock' => $this->stockService
                ->getReservedStock($variant),

            'stock' => $this->stockService
                ->getStock($variant),

            'available_stock' => $availableStock,
            'in_stock' => $availableStock > 0,

            'price' => $this->toFloat($variant->price),
            'regular_sale_price' => $this->toFloat($variant->sale_price),
            'sale_price' => $this->toFloat($sellingPrice),

            'discount_percentage' => DiscountCalculator::percentage(
                $variant->price,
                $sellingPrice,
            ),

            ...$this->formatFlashSale($flashSale),

            'attributes' => $variant->attributeValues
                ->map(fn($attributeValue) => [
                    'name' => $attributeValue->attribute?->name,
                    'value' => $attributeValue->value,
                    'unit' => $attributeValue->unit?->symbol,
                ])
                ->values()
                ->all(),

            'images' => $this->formatImages($variant),
        ];
    }

    private function getSellingPrice(
        Variant $variant,
        mixed $flashSale,
    ): float|string {
        if ($flashSale !== null) {
            return $flashSale->pivot->sale_price;
        }

        return $variant->sale_price ?? $variant->price;
    }

    private function formatFlashSale(mixed $flashSale): array
    {
        $quantityLimit = $flashSale?->pivot?->quantity_limit;
        $soldQuantity = $flashSale?->pivot?->sold_quantity;

        return [
            'is_flash_sale' => $flashSale !== null,
            'flash_sale_name' => $flashSale?->name,

            'flash_sale_starts_at' => $flashSale?->starts_at
                    ?->toIso8601String(),

            'flash_sale_ends_at' => $flashSale?->ends_at
                    ?->toIso8601String(),

            'flash_sale_quantity_limit' => $quantityLimit !== null
                ? (float) $quantityLimit
                : null,

            'flash_sale_sold_quantity' => $soldQuantity !== null
                ? (float) $soldQuantity
                : null,

            'flash_sale_remaining_quantity' => $quantityLimit !== null
                && $soldQuantity !== null
                ? max(
                    0,
                    (float) $quantityLimit - (float) $soldQuantity,
                )
                : null,
        ];
    }

    private function formatImages(Variant $variant): array
    {
        $sharedImages = $variant->productColorGallery?->images;

        $images = is_array($sharedImages) && count($sharedImages) > 0
            ? $sharedImages
            : ($variant->images ?? []);

        if (!is_array($images)) {
            return [];
        }

        return collect($images)
            ->filter(fn($image) => is_string($image) && $image !== '')
            ->map(
                fn(string $image) => preg_match('/^https?:\/\//i', $image)
                    ? $image
                    : Storage::disk('public')->url($image),
            )
            ->values()
            ->all();
    }

    private function toFloat(mixed $value): ?float
    {
        return $value !== null ? (float) $value : null;
    }
}