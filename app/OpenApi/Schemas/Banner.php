<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Banner',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'integer',
            example: 1
        ),

        new OA\Property(
            property: 'title',
            type: 'string',
            example: 'Summer Sale'
        ),

        new OA\Property(
            property: 'image',
            type: 'string',
            format: 'uri',
            example: 'https://example.com/banner.jpg'
        ),

        new OA\Property(
            property: 'link',
            type: 'string',
            format: 'uri',
            nullable: true,
            example: 'https://example.com/products'
        ),
    ]
)]
class Banner
{
}