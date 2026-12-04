<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    description: 'API documentation for the Ecommerce application',
    title: 'Ecommerce API'
)]

#[OA\SecurityScheme(
    securityScheme: 'apiToken',
    type: 'apiKey',
    description: 'Enter your API token',
    name: 'api_token',
    in: 'header'
)]
#[OA\OpenApi(
    security: [['apiToken' => []]]
)]
class OpenApi {}
