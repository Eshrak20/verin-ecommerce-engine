<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Checkout
{
    #[OA\Get(
        path: '/api/v1/checkout/payment-methods',
        summary: 'Get available checkout payment methods',
        security: [['apiToken' => []]],
        tags: ['Cart and checkout'],
        responses: [
            new OA\Response(response: 200, description: 'Payment method switches and supported manual providers.'),
        ],
    )]
    public function paymentMethods(): void {}

    #[OA\Get(
        path: '/api/v1/cart',
        summary: 'View your cart',
        description: 'Use data.items to look up the cart item IDs for checkout.',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        responses: [
            new OA\Response(response: 200, description: 'Cart retrieved successfully.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
        ],
    )]
    public function cart(): void {}

    #[OA\Post(
        path: '/api/v1/cart/items',
        summary: 'Add a product variant to your cart',
        description: 'Replace the example variant_id with an in-stock variant ID from the product details endpoint.',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['variant_id'],
                properties: [
                    new OA\Property(property: 'variant_id', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', default: 1, minimum: 1, example: 1),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Item added. Copy its cart item ID from data.items.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
            new OA\Response(response: 422, description: 'Invalid variant or insufficient stock.'),
        ],
    )]
    public function addItem(): void {}

    #[OA\Post(
        path: '/api/v1/orders',
        summary: 'Place an order',
        description: 'For manual checkout, submit the payment_provider and transaction_id. The order remains pending until an administrator verifies the transfer.',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_name', 'customer_phone', 'shipping_address', 'delivery_area', 'payment_method', 'cart_item_ids'],
                properties: [
                    new OA\Property(property: 'customer_name', type: 'string', example: 'Demo Customer'),
                    new OA\Property(property: 'customer_email', description: 'Required for SSLCOMMERZ.', type: 'string', format: 'email', example: 'swagger-demo@example.com'),
                    new OA\Property(property: 'customer_phone', type: 'string', example: '01000000000'),
                    new OA\Property(
                        property: 'shipping_address',
                        required: ['address', 'city', 'district'],
                        properties: [
                            new OA\Property(property: 'address', type: 'string', example: '1 Demo Road'),
                            new OA\Property(property: 'city', type: 'string', example: 'Dhaka'),
                            new OA\Property(property: 'district', type: 'string', example: 'Dhaka'),
                        ],
                        type: 'object',
                    ),
                    new OA\Property(property: 'delivery_area', type: 'string', enum: ['inside_dhaka', 'outside_dhaka'], example: 'inside_dhaka'),
                    new OA\Property(property: 'payment_method', type: 'string', enum: ['cod', 'sslcommerz', 'manual'], example: 'cod'),
                    new OA\Property(property: 'payment_provider', description: 'Required for manual mobile payments.', type: 'string', enum: ['bkash', 'nagad']),
                    new OA\Property(property: 'transaction_id', description: 'Required for manual mobile payments.', type: 'string', maxLength: 64),
                    new OA\Property(property: 'cart_item_ids', type: 'array', items: new OA\Items(type: 'integer'), minItems: 1, uniqueItems: true, example: [1]),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Order created successfully.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
            new OA\Response(response: 422, description: 'Invalid checkout data or unavailable stock.'),
        ],
    )]
    public function placeOrder(): void {}

    #[OA\Post(
        path: '/api/v1/checkout/guest',
        summary: 'Place a guest order',
        description: 'Submit variant IDs and quantities directly. Customer details are stored on the order. For manual checkout, include payment_provider and transaction_id.',
        security: [['apiToken' => []]],
        tags: ['Cart and checkout'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(example: [
                'customer_name' => 'Demo Customer',
                'customer_phone' => '01000000000',
                'shipping_address' => ['address' => '1 Demo Road', 'city' => 'Dhaka', 'district' => 'Dhaka'],
                'delivery_area' => 'inside_dhaka',
                'payment_method' => 'cod',
                'items' => [['variant_id' => 1, 'quantity' => 2]],
            ]),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Guest order created successfully.'),
            new OA\Response(response: 422, description: 'Invalid checkout details or insufficient stock.'),
            new OA\Response(response: 429, description: 'Checkout rate limit exceeded.'),
        ],
    )]
    public function guestCheckout(): void {}

    #[OA\Get(
        path: '/api/v1/parcels',
        summary: 'List your parcels',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        responses: [
            new OA\Response(response: 200, description: 'Paginated parcels belonging to the authenticated customer.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
        ],
    )]
    public function parcels(): void {}

    #[OA\Get(
        path: '/api/v1/orders/{order}/tracking',
        summary: 'Track parcels for your order',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order and parcel statuses. Parcels are empty until a shipment is created.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
            new OA\Response(response: 404, description: 'Order was not found for the current customer.'),
        ],
    )]
    public function tracking(): void {}

    #[OA\Get(
        path: '/api/v1/orders',
        summary: 'View your order history',
        security: [['apiToken' => [], 'customerToken' => []]],
        tags: ['Cart and checkout'],
        responses: [
            new OA\Response(response: 200, description: 'Orders retrieved successfully.'),
            new OA\Response(response: 401, description: 'Missing or invalid credentials.'),
        ],
    )]
    public function orders(): void {}
}
