<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'SubCategory',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'integer',
            example: 1
        ),

        new OA\Property(
            property: 'name',
            type: 'string',
            example: 'Mobile'
        ),

        new OA\Property(
            property: 'brands',
            type: 'array',
            items: new OA\Items(
                ref: '#/components/schemas/Brand'
            )
        ),
    ]
)]
class SubCategory
{
}