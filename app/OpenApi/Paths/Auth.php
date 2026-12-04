<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class Auth
{
    #[OA\Post(
        path: '/api/v1/auth/signup',
        summary: 'Register a new user',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'Password123'),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: 'Password123'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Registration pending. An OTP has been sent to your email.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function signup(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/login',
        summary: 'Authenticate a user',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'Password123'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful.'),
            new OA\Response(response: 401, description: 'Invalid credentials.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function login(): void
    {
        //
    }

    #[OA\Get(
        path: '/api/v1/auth/myprofile',
        summary: 'Get authenticated user profile',
        tags: ['Auth'],
        security: [['apiToken' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Authenticated user fetched successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated.'),
        ],
    )]
    public function myprofile(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/logout',
        summary: 'Log out the authenticated user',
        tags: ['Auth'],
        security: [['apiToken' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Logout successful.'),
            new OA\Response(response: 401, description: 'Unauthenticated.'),
        ],
    )]
    public function logout(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/forgot-password',
        summary: 'Request a password reset OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset OTP request processed.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function forgotPassword(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/reset-password',
        summary: 'Reset password using OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'otp', type: 'string'),
                    new OA\Property(property: 'password', type: 'string', format: 'password'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset successful.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function resetPassword(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/change-password',
        summary: 'Change authenticated user password',
        tags: ['Auth'],
        security: [['apiToken' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['current_password', 'password'],
                properties: [
                    new OA\Property(property: 'current_password', type: 'string', format: 'password'),
                    new OA\Property(property: 'password', type: 'string', format: 'password'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password changed successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function changePassword(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/send-otp',
        summary: 'Send an OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'purpose', type: 'string', example: 'email_verification'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP sent successfully.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function sendOtp(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/resend-otp',
        summary: 'Resend an OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'purpose', type: 'string', example: 'email_verification'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP resent successfully.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function resendOtp(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/verify-email',
        summary: 'Verify email and complete registration',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'otp', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Registration successful.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function verifyEmail(): void
    {
        //
    }

    #[OA\Post(
        path: '/api/v1/auth/verify-otp',
        summary: 'Verify an OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'otp', type: 'string'),
                    new OA\Property(property: 'purpose', type: 'string', example: 'email_verification'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP verified successfully.'),
            new OA\Response(response: 201, description: 'Registration successful for email verification.'),
            new OA\Response(response: 422, description: 'Validation failed.'),
        ],
    )]
    public function verifyOtp(): void
    {
        //
    }
}
