<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    description: <<<'MARKDOWN'
    ### Try the API locally
    1. Click **Authorize** and enter the `API_TOKEN` from your local `.env` in **apiToken**.
    2. Open **Home → GET /api/v1/home**, then click **Try it out → Execute**. An empty catalog is valid on a fresh install.
    3. Under **Auth**, run signup with the sample body. Find the six-digit code in `storage/logs/laravel.log` when `MAIL_MAILER=log`, then run verify-email with the same email and that code.
    4. Copy `data.token` into **customerToken** in **Authorize** and execute **GET /api/v1/auth/myprofile**. Paste the token by itself; Swagger adds the Bearer prefix.
    5. To try checkout, create an active product with a stocked variant in the admin panel. Look up its slug and variant ID through **Products**, add it to your cart, and use the returned cart item ID in the cash-on-delivery example.
    MARKDOWN,
    title: 'Ecommerce API'
)]

#[OA\SecurityScheme(
    securityScheme: 'apiToken',
    type: 'apiKey',
    description: 'Enter the API_TOKEN value from your local .env file.',
    name: 'api_token',
    in: 'header'
)]
#[OA\SecurityScheme(
    securityScheme: 'customerToken',
    type: 'http',
    description: 'Paste data.token from login or email verification.',
    scheme: 'bearer'
)]
#[OA\OpenApi(
    security: [['apiToken' => []]]
)]
class OpenApi {}
