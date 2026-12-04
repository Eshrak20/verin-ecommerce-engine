<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'HomeResponse',
    type: 'object',
    required: ['success', 'message', 'data'],
    properties: [
        new OA\Property(
            property: 'success',
            type: 'boolean',
            example: true
        ),

        new OA\Property(
            property: 'message',
            type: 'string',
            example: 'Home data retrieved successfully.'
        ),

        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'banners',
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Banner'
                    )
                ),

                new OA\Property(
                    property: 'categories',
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Category'
                    )
                ),

                new OA\Property(
                    property: 'featured_products',
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Product'
                    )
                ),

                new OA\Property(
                    property: 'flash_sale',
                    type: 'object',
                    example: []
                ),

                new OA\Property(
                    property: 'new_arrivals',
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Product'
                    )
                ),

                new OA\Property(
                    property: 'best_sale',
                    type: 'array',
                    items: new OA\Items(
                        ref: '#/components/schemas/Product'
                    )
                ),
            ]
        ),
    ]
)]
class HomeResponse
{
}