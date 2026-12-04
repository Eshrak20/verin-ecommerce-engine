<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Home
{
    #[OA\Get(
        path: '/api/v1/home',
        summary: 'Get home page data',
        tags: ['Home'],
        security: [['apiToken' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Home data retrieved successfully.',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/HomeResponse'
                )
            ),
        ],
    )]
    public function index(): void
    {
        //
    }

    #[OA\Get(
        path: '/api/v1/home/navbar',
        summary: 'Get navbar categories',
        tags: ['Home'],
        security: [['apiToken' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Navbar data retrieved successfully.',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/NavbarResponse'
                )
            ),
        ],
    )]
    public function navbar(): void
    {
        //
    }
}