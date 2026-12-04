<?php

namespace App\Services;

use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\SubCategory;

class SkuGeneratorService
{
    public function generate(?int $productId, ?int $subCategoryId, ?int $brandId, array $attributeValueIds = [], int $variantIndex = 0): ?string
    {
        $subCategory = $subCategoryId ? SubCategory::find($subCategoryId) : null;
        $brand = $brandId ? Brand::find($brandId) : null;

        $productCode = $productId !== null
            ? str_pad($productId + $variantIndex, 4, '0', STR_PAD_LEFT)
            : (string) random_int(1000, 9999);
        $subCategoryCode = $subCategory ? $this->makeCode($subCategory->name) : null;
        $brandCode = $brand ? $this->makeCode($brand->name) : null;

        $attributeValues = AttributeValue::with('attribute')->whereIn('id', $attributeValueIds)->get();

        $attributeCode = $attributeValues
            ->sortBy(fn($attributeValue) => $attributeValue->attribute->name)
            ->take(2)
            ->map(fn($attributeValue) => substr($attributeValue->value, 0, 4))
            ->implode('-');

        return implode('-', array_filter([
            $subCategoryCode,
            $brandCode,
            $attributeCode,
            $productCode,
        ]));
    }

    private function makeCode(string $value): string
    {
        return substr($value, 0, 3);
    }
}
