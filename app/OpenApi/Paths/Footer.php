<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Footer
{
    #[OA\Get(
        path: '/api/v1/footer',
        summary: 'Get footer categories and items',
        tags: ['Footer'],
        security: [['apiToken' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Footer data retrieved successfully.',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/FooterResponse'
                )
            ),
        ],
    )]
    public function index(): void
    {
        //
    }

    #[OA\Get(
        path: '/api/v1/footer/{slug}',
        summary: 'Get footer item details',
        tags: ['Footer'],
        security: [['apiToken' => []]],
        parameters: [
            new OA\Parameter(
                name: 'slug',
                description: 'Slug of the footer item',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Footer item retrieved successfully.',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/FooterItemResponse'
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Footer item not found.'
            ),
        ],
    )]
    public function show(): void
    {
        //
    }
}