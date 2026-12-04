<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Product
{
    #[OA\Get(
        path: '/api/v1/products/{slug}',
        operationId: 'getProductDetails',
        summary: 'Get product details by slug',
        description: 'Retrieve a product and its variants using its unique slug. No API token is required.',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'slug',
                description: 'Unique product slug',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'string',
                    example: 'minikat-chal'
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Product details retrieved successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Product details retrieved successfully.'
                        ),
                        new OA\Property(
                            property: 'code',
                            type: 'integer',
                            example: 200
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/ProductDetails'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Product not found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: false
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Product not found.'
                        ),
                        new OA\Property(
                            property: 'code',
                            type: 'integer',
                            example: 404
                        ),
                        new OA\Property(
                            property: 'data',
                            nullable: true
                        ),
                    ]
                )
            ),
        ]
    )]
    public function show(): void {}
}