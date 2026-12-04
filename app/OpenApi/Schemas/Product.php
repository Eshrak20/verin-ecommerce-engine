<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Product',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Minikat Chal'),
        new OA\Property(property: 'slug', type: 'string', example: 'minikat-chal'),
        new OA\Property(property: 'image', type: 'string', nullable: true),
        new OA\Property(property: 'category_name', type: 'string', nullable: true),
        new OA\Property(property: 'subcategory_name', type: 'string', nullable: true),
        new OA\Property(property: 'brand_name', type: 'string', nullable: true),
        new OA\Property(property: 'sku', type: 'string'),
        new OA\Property(property: 'unit', type: 'string', nullable: true),
        new OA\Property(property: 'price', type: 'number', format: 'float'),
        new OA\Property(property: 'regular_sale_price', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'sale_price', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float'),
        new OA\Property(property: 'is_flash_sale', type: 'boolean'),
        new OA\Property(property: 'flash_sale_name', type: 'string', nullable: true),
        new OA\Property(property: 'flash_sale_starts_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'flash_sale_ends_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'flash_sale_quantity_limit', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'flash_sale_sold_quantity', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'flash_sale_remaining_quantity', type: 'number', format: 'float', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'ProductDetails',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Minikat Chal'),
        new OA\Property(property: 'slug', type: 'string', example: 'minikat-chal'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'image', type: 'string', nullable: true),
        new OA\Property(property: 'category_name', type: 'string', nullable: true),
        new OA\Property(property: 'subcategory_name', type: 'string', nullable: true),
        new OA\Property(property: 'brand_name', type: 'string', nullable: true),
        new OA\Property(
            property: 'variants',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/ProductDetailVariant')
        ),
    ]
)]
#[OA\Schema(
    schema: 'ProductDetailVariant',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'sku', type: 'string', example: 'MINIKAT-001'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, example: 'kg'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 120),
        new OA\Property(property: 'regular_sale_price', type: 'number', format: 'float', nullable: true, example: 110),
        new OA\Property(property: 'sale_price', type: 'number', format: 'float', nullable: true, example: 100),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', example: 16.67),
        new OA\Property(
            property: 'images',
            type: 'array',
            items: new OA\Items(type: 'string', format: 'uri')
        ),
    ]
)]
class Product {}
