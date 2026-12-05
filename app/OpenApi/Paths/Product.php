<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Product
{
    #[OA\Post(
        path: '/api/v1/products/search',
        summary: 'Search the catalog',
        description: 'Try the example query, or enter part of a product name from your local catalog. An empty result is valid.',
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['q'],
                properties: [
                    new OA\Property(property: 'q', type: 'string', maxLength: 100, minLength: 1, example: 'shirt'),
                    new OA\Property(property: 'per_page', type: 'integer', maximum: 100, minimum: 1, example: 10),
                    new OA\Property(property: 'page', type: 'integer', minimum: 1, example: 1),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Search results returned.'),
            new OA\Response(response: 401, description: 'Missing or invalid API token.'),
            new OA\Response(response: 422, description: 'Invalid search request.'),
        ],
    )]
    public function search(): void {}

    #[OA\Get(
        path: '/api/v1/products/{slug}',
        operationId: 'getProductDetails',
        summary: 'Get product details by slug',
        description: 'Retrieve a product and its variants using its unique slug. Replace the example with a slug from product search.',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'slug',
                description: 'Unique product slug',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'string',
                    example: 'demo-shirt'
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
