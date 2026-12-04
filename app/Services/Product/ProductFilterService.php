<?php

namespace App\Services\Product;

use Illuminate\Database\Eloquent\Builder;

class ProductFilterService
{
    /**
     * Generate dynamic attribute filters for the current catalog context.
     *
     * Counts represent unique products, not variants.
     */
    public function getDynamicFilters(Builder $query): array
    {
        $products = $query
            ->with([
                'variants.attributeValues.attribute',
            ])
            ->get();

        $filters = [];

        foreach ($products as $product) {
            foreach ($product->variants as $variant) {
                foreach ($variant->attributeValues as $attributeValue) {
                    $attribute = $attributeValue->attribute;

                    if (!$attribute) {
                        continue;
                    }

                    $attributeId = $attribute->id;
                    $value = $attributeValue->value;

                    if (!isset($filters[$attributeId])) {
                        $filters[$attributeId] = [
                            'id' => $attributeId,
                            'name' => $attribute->name,
                            'options' => [],
                        ];
                    }

                    if (!isset(
                        $filters[$attributeId]['options'][$value]
                    )) {
                        $filters[$attributeId]['options'][$value] = [
                            'value' => $value,
                            'product_ids' => [],
                        ];
                    }

                    // Use product IDs as keys to avoid duplicate counts
                    // when multiple variants share the same attribute value.
                    $filters[$attributeId]['options'][$value]['product_ids'][$product->id] = true;
                }
            }
        }

        foreach ($filters as &$filter) {
            $filter['options'] = array_values(array_unique(
                array_map(
                    fn($option) => $option['value'],
                    $filter['options']
                )
            ));
        }

        unset($filter);

        return array_values($filters);
    }
}
