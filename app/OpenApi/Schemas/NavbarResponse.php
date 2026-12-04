<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'NavbarResponse',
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
            example: 'Navbar data retrieved successfully.'
        ),

        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(
                ref: '#/components/schemas/Category'
            )
        ),
    ]
)]
class NavbarResponse
{
}