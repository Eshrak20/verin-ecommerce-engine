<?php

namespace Tests\Feature;

use App\Models\IntegrationSetting;
use App\Models\PendingUser;
use App\Models\User;
use App\Models\UserVerification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_creates_pending_user_and_sends_verification_otp(): void
    {
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/signup', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'customer@example.com')
            ->assertJsonPath('data.email_verification_required', true)
            ->assertJsonMissingPath('data.token')
            ->assertJsonMissingPath('data.token_type');

        $pendingUser = PendingUser::query()->where('email', 'customer@example.com')->firstOrFail();

        $this->assertDatabaseMissing('users', [
            'email' => 'customer@example.com',
        ]);
        $this->assertNotNull($pendingUser->otp);
        Notification::assertSentTo($pendingUser, VerifyEmailNotification::class);
    }

    public function test_verify_email_creates_user_profile_token_and_deletes_pending_user(): void
    {
        PendingUser::query()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'otp' => Hash::make('123456'),
            'expired_at' => now()->addMinutes(10),
        ]);

        $response = $this->postJson('/api/v1/auth/verify-email', [
            'email' => 'customer@example.com',
            'otp' => '123456',
        ], [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Registration successful.')
            ->assertJsonPath('data.verified', true)
            ->assertJsonPath('data.user.email', 'customer@example.com')
            ->assertJsonStructure(['data' => ['token']])
            ->assertJsonMissingPath('data.token_type');

        $user = User::query()->where('email', 'customer@example.com')->firstOrFail();

        $this->assertNotNull($user->email_verified_at);
        $this->assertNotNull($user->profile);
        $this->assertDatabaseMissing('pending_users', [
            'email' => 'customer@example.com',
        ]);
    }

    public function test_login_returns_customer_token_without_token_type(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@example.com',
            'password' => 'password',
        ], [
            'api_token' => config('services.api.token'),
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token']])
            ->assertJsonMissingPath('data.token_type');
    }

    public function test_google_redirect_requires_an_enabled_admin_configuration(): void
    {
        $this->get('/auth/google/redirect')
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'Google login is not configured by the administrator.');
    }

    public function test_google_callback_creates_a_verified_customer_and_returns_a_token(): void
    {
        $this->configureGoogle();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ]),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-sub-123',
                'email' => 'google@example.com',
                'email_verified' => true,
                'name' => 'Google Customer',
            ]),
        ]);

        $redirect = $this->get('/auth/google/redirect')->assertRedirect();
        parse_str((string) parse_url((string) $redirect->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->getJson('/auth/google/callback?'.http_build_query([
            'code' => 'authorization-code',
            'state' => $query['state'],
        ]))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'google@example.com')
            ->assertJsonStructure(['data' => ['token']]);

        $this->assertDatabaseHas('users', [
            'email' => 'google@example.com',
            'google_id' => 'google-sub-123',
        ]);
    }

    public function test_google_login_links_an_existing_customer_by_verified_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Existing Customer',
            'email' => 'google@example.com',
        ]);
        $this->configureGoogle();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-access-token']),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-sub-456',
                'email' => 'google@example.com',
                'email_verified' => true,
                'name' => 'Google Customer',
            ]),
        ]);

        $redirect = $this->get('/auth/google/redirect')->assertRedirect();
        parse_str((string) parse_url((string) $redirect->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->getJson('/auth/google/callback?'.http_build_query([
            'code' => 'authorization-code',
            'state' => $query['state'],
        ]))->assertOk();

        $this->assertSame($user->id, User::query()->where('google_id', 'google-sub-456')->value('id'));
        $this->assertDatabaseCount('users', 1);
    }

    private function configureGoogle(): void
    {
        IntegrationSetting::query()->create([
            'key' => 'google',
            'credentials' => [
                'client_id' => 'client-id',
                'client_secret' => 'client-secret',
            ],
            'settings' => [
                'redirect_uri' => 'http://localhost/auth/google/callback',
            ],
            'is_enabled' => true,
        ]);
    }

    public function test_login_returns_email_verification_flag_for_pending_user(): void
    {
        Notification::fake();

        $pendingUser = PendingUser::query()->create([
            'name' => 'Pending Customer',
            'email' => 'pending@example.com',
            'password' => 'password',
            'otp' => Hash::make('123456'),
            'expired_at' => now()->addMinutes(10),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'pending@example.com',
            'password' => 'password',
        ], [
            'api_token' => config('services.api.token'),
        ])
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Email verification required. A new OTP has been sent.')
            ->assertJsonPath('data.email', 'pending@example.com')
            ->assertJsonPath('data.email_verification_required', true);

        Notification::assertSentTo($pendingUser, VerifyEmailNotification::class);
    }

    public function test_verify_otp_for_login_returns_token_without_token_type(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
        ]);

        UserVerification::query()->create([
            'user_id' => $user->id,
            'email' => $user->email,
            'otp' => Hash::make('123456'),
            'purpose' => 'login',
            'expired_at' => now()->addMinutes(10),
        ]);

        $this->postJson('/api/v1/auth/verify-otp', [
            'email' => 'customer@example.com',
            'otp' => '123456',
            'purpose' => 'login',
        ], [
            'api_token' => config('services.api.token'),
        ])
            ->assertOk()
            ->assertJsonPath('data.verified', true)
            ->assertJsonStructure(['data' => ['token']])
            ->assertJsonMissingPath('data.token_type');

        $this->assertDatabaseMissing('user_verifications', [
            'email' => 'customer@example.com',
            'purpose' => 'login',
        ]);
    }

    public function test_change_password_requires_authenticated_customer(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/auth/change-password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ], [
            'api_token' => config('services.api.token'),
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_api_token_middleware_uses_configured_token(): void
    {
        config(['services.api.token' => 'configured-token']);

        $this->postJson('/api/v1/auth/login', [], [
            'api_token' => 'wrong-token',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Api Token Missing');

        $this->postJson('/api/v1/auth/login', [], [
            'api_token' => 'configured-token',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 422)
            ->assertJsonPath('data.errors.email.0', 'The email field is required.')
            ->assertJsonPath('data.errors.password.0', 'The password field is required.');
    }

    public function test_login_is_rate_limited_after_too_many_attempts(): void
    {
        User::factory()->create([
            'email' => 'throttled@example.com',
            'password' => Hash::make('password'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'throttled@example.com',
                'password' => 'wrong-password',
            ], [
                'api_token' => config('services.api.token'),
            ])->assertUnprocessable();
        }

        $this->postJson('/api/v1/auth/login', [
            'email' => 'throttled@example.com',
            'password' => 'wrong-password',
        ], [
            'api_token' => config('services.api.token'),
        ])->assertTooManyRequests();
    }
}
