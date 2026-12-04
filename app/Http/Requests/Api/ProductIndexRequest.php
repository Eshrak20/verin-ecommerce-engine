<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'sub_category_id' => [
                'nullable',
                'integer',
                'exists:sub_categories,id',
            ],

            'brand_id' => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],

            'is_featured' => [
                'sometimes',
                'boolean',
            ],

            'in_stock' => [
                'sometimes',
                'boolean',
            ],

            'price_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'price_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:price_min',
            ],

            'attributes' => [
                'sometimes',
                'array',
            ],

            'attributes.*' => [
                'array',
            ],

            'attributes.*.*' => [
                'string',
                'max:255',
            ],

            'sort_by' => [
                'sometimes',
                'string',
                'in:name,price,created_at',
            ],

            'sort_direction' => [
                'sometimes',
                'string',
                'in:asc,desc',
            ],

            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
            ],
        ];
    }
}
