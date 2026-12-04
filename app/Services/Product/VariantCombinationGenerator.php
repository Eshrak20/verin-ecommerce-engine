<?php

namespace App\Services\Product;

use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductColorGallery;
use App\Models\Variant;
use App\Services\SkuGeneratorService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VariantCombinationGenerator
{
    public function __construct(
        private readonly SkuGeneratorService $skuGenerator,
    ) {}

    public function generate(
        Product $product,
        array $attributeValueIds,
        float $price,
        ?int $unitId = null,
    ): array {
        if ($price < 0) {
            throw ValidationException::withMessages([
                'price' => 'Regular price cannot be negative.',
            ]);
        }

        $values = AttributeValue::query()
            ->with('attribute')
            ->whereIn('id', array_unique($attributeValueIds))
            ->where('is_active', true)
            ->get();

        if ($values->count() !== count(array_unique($attributeValueIds))) {
            throw ValidationException::withMessages([
                'attribute_value_ids' =>
                'One or more selected attribute values are invalid or inactive.',
            ]);
        }

        $groups = $values
            ->groupBy('attribute_id')
            ->map(fn($items) => $items->values());

        if ($groups->count() < 2) {
            throw ValidationException::withMessages([
                'attribute_value_ids' =>
                'Select values from at least two different attributes.',
            ]);
        }

        $combinations = [[]];

        foreach ($groups as $group) {
            $next = [];

            foreach ($combinations as $combination) {
                foreach ($group as $value) {
                    $next[] = [...$combination, $value];
                }
            }

            $combinations = $next;
        }

        return DB::transaction(function () use (
            $product,
            $combinations,
            $price,
            $unitId,
        ): array {
            $existing = $product->variants()
                ->with('attributeValues:id')
                ->lockForUpdate()
                ->get();

            $existingKeys = $existing
                ->map(fn(Variant $variant) => $this->combinationKey(
                    $variant->attributeValues->pluck('id')->all()
                ))
                ->flip()
                ->all();

            $created = 0;
            $skipped = 0;
            $variantIndex = 0;

            foreach ($combinations as $combination) {
                $ids = collect($combination)
                    ->pluck('id')
                    ->map(fn($id) => (int) $id)
                    ->all();

                $key = $this->combinationKey($ids);

                if (isset($existingKeys[$key])) {
                    $skipped++;
                    continue;
                }

                $sku = null;

                // Keep trying if the generated SKU already exists.
                for ($attempt = 0; $attempt < 100; $attempt++) {
                    $sku = $this->skuGenerator->generate(
                        $product->id,
                        $product->subcategory_id,
                        $product->brand_id,
                        $ids,
                        $variantIndex++,
                    );

                    if ($sku && ! Variant::where('sku', $sku)->exists()) {
                        break;
                    }

                    $sku = null;
                }

                if (! $sku) {
                    throw ValidationException::withMessages([
                        'attribute_value_ids' =>
                        'A unique SKU could not be generated. Please try again.',
                    ]);
                }

                $colorValue = collect($combination)->first(
                    fn(AttributeValue $value) =>
                    strtolower($value->attribute?->name ?? '') === 'color'
                );

                $galleryId = $colorValue
                    ? ProductColorGallery::query()
                    ->where('product_id', $product->id)
                    ->where('attribute_value_id', $colorValue->id)
                    ->value('id')
                    : null;

                $variant = $product->variants()->create([
                    'unit_id' => $unitId,
                    'sku' => $sku,
                    'price' => $price,
                    'sale_price' => null,
                    'minimum_sale_quantity' => 1,
                    'sale_quantity_increment' => 1,
                    'low_stock_threshold' => 5,
                    'images' => [],
                    'status' => true,
                ]);

                $variant->attributeValues()->sync($ids);
                $variant->syncColorGallery();

                $existingKeys[$key] = true;
                $created++;
            }

            return [
                'created' => $created,
                'skipped' => $skipped,
                'total_combinations' => count($combinations),
            ];
        });
    }

    private function combinationKey(array $ids): string
    {
        $ids = array_map('intval', $ids);
        sort($ids);

        return implode('-', $ids);
    }
}
