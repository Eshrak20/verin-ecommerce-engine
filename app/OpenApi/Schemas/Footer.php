<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'FooterItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Privacy Policy'),
        new OA\Property(property: 'slug', type: 'string', example: 'privacy-policy'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'FooterCategory',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Company'),
        new OA\Property(property: 'slug', type: 'string', example: 'company'),
        new OA\Property(
            property: 'items',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/FooterItem')
        ),
    ]
)]
#[OA\Schema(
    schema: 'FooterResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Footer data retrieved successfully.'),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'categories',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/FooterCategory')
                ),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'FooterItemResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Footer item retrieved successfully.'),
        new OA\Property(
            property: 'data',
            ref: '#/components/schemas/FooterItem'
        ),
    ]
)]
class Footer {}