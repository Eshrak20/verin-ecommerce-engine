<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ApiErrorResponseTest extends TestCase
{
    public function test_missing_api_get_route_returns_the_standard_json_envelope_without_an_accept_header(): void
    {
        $this->get('/api/v1/route-that-does-not-exist')
            ->assertNotFound()
            ->assertExactJson([
                'success' => false,
                'message' => 'The requested API route or resource was not found.',
                'code' => 404,
                'data' => null,
            ]);
    }

    public function test_missing_api_post_route_returns_the_standard_json_envelope(): void
    {
        $this->postJson('/api/v1/route-that-does-not-exist')
            ->assertNotFound()
            ->assertExactJson([
                'success' => false,
                'message' => 'The requested API route or resource was not found.',
                'code' => 404,
                'data' => null,
            ]);
    }

    public function test_missing_web_route_keeps_the_html_error_page(): void
    {
        $this->get('/route-that-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page Not Found');
    }

    public function test_form_data_without_a_bearer_token_returns_401_without_redirecting_to_login(): void
    {
        $this->post('/api/v1/products/onek-valo-chal/reviews', [
            'rating' => '5',
            'review' => 'Good product',
        ])->assertUnauthorized()->assertExactJson([
            'success' => false,
            'message' => 'Unauthenticated.',
            'code' => 401,
            'data' => null,
        ])->assertHeaderMissing('Location');
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function test_unexpected_api_errors_use_the_standard_envelope_without_exposing_details(bool $debug): void
    {
        config(['app.debug' => $debug]);
        Route::get('/api/_test/unexpected-error', function (): never {
            throw new \RuntimeException('Sensitive internal failure details');
        });

        $this->get('/api/_test/unexpected-error')->assertInternalServerError()->assertExactJson([
            'success' => false,
            'message' => 'Unable to process your request. Please try again later.',
            'code' => 500,
            'data' => null,
        ]);
    }

    public function test_api_rate_limit_errors_preserve_retry_headers_and_use_the_standard_envelope(): void
    {
        Route::get('/api/_test/rate-limited', function (): never {
            abort(429, 'Internal rate limit details', ['Retry-After' => '60']);
        });

        $this->get('/api/_test/rate-limited')->assertTooManyRequests()
            ->assertHeader('Retry-After', '60')->assertExactJson([
                'success' => false,
                'message' => 'Too many requests. Please wait before trying again.',
                'code' => 429,
                'data' => null,
            ]);
    }

    public function test_unsupported_api_method_returns_a_formatted_405_with_allowed_methods(): void
    {
        $this->put('/api/v1/products/example/reviews')->assertMethodNotAllowed()
            ->assertHeader('Allow', 'GET, HEAD, POST')
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 405)
            ->assertJsonPath('message', 'This HTTP method is not allowed for this endpoint.');
    }

    public function test_admin_guest_still_redirects_to_filament_login(): void
    {
        $this->get('/admin')->assertRedirect(route('filament.admin.auth.login'));
    }
}
