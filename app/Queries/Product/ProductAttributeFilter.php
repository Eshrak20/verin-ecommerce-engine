<?php

namespace App\Queries\Product;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductAttributeFilter
{
    public function apply(
        Builder $query,
        Request $request
    ): Builder {
        $attributes = $request->input('attributes', []);

        foreach ($attributes as $attributeId => $values) {
            if (!is_array($values) || empty($values)) {
                continue;
            }

            $query->whereHas(
                'variants',
                function (Builder $variantQuery) use (
                    $attributeId,
                    $values
                ) {
                    $variantQuery
                        ->where('status', true)
                        ->whereHas(
                            'attributeValues',
                            function (Builder $valueQuery) use (
                                $attributeId,
                                $values
                            ) {
                                $valueQuery
                                    ->where(
                                        'attribute_id',
                                        $attributeId
                                    )
                                    ->whereIn('value', $values);
                            }
                        );
                }
            );
        }

        return $query;
    }
}
