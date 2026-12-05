<?php

namespace App\Services;

use App\Models\User;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleAuthService
{
    private const STATE_TTL_MINUTES = 10;

    public function __construct(
        private readonly IntegrationSettingsService $settings,
    ) {}

    public function authorizationUrl(): string
    {
        $config = $this->configuration();
        $state = Str::random(64);

        Cache::put($this->stateKey($state), true, now()->addMinutes(self::STATE_TTL_MINUTES));

        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $config['client_id'],
            'redirect_uri' => $config['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);
    }

    public function authenticate(string $code, string $state): User
    {
        $config = $this->configuration();

        if (! Cache::pull($this->stateKey($state))) {
            throw new RuntimeException('The Google authentication request is invalid or has expired.');
        }

        try {
            $token = Http::asForm()
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => $config['client_id'],
                    'client_secret' => $config['client_secret'],
                    'redirect_uri' => $config['redirect_uri'],
                    'grant_type' => 'authorization_code',
                ])
                ->throw()
                ->json();

            $profile = Http::withToken((string) ($token['access_token'] ?? ''))
                ->get('https://openidconnect.googleapis.com/v1/userinfo')
                ->throw()
                ->json();
        } catch (RequestException $exception) {
            throw new RuntimeException('Google authentication could not be completed.', previous: $exception);
        }

        if (($profile['email_verified'] ?? false) !== true
            || ! filled($profile['sub'] ?? null)
            || ! filled($profile['email'] ?? null)
        ) {
            throw new RuntimeException('Google did not return a verified email address.');
        }

        return DB::transaction(function () use ($profile): User {
            $user = User::query()->where('google_id', $profile['sub'])->first()
                ?? User::query()->where('is_guest', false)->where('email', $profile['email'])->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $profile['sub'],
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                return $user;
            }

            $user = User::query()->create([
                'name' => $profile['name'] ?? Str::before($profile['email'], '@'),
                'email' => $profile['email'],
                'google_id' => $profile['sub'],
                'password' => Str::random(64),
                'email_verified_at' => now(),
            ]);

            $user->profile()->create();

            return $user;
        });
    }

    /**
     * @return array{client_id: string, client_secret: string, redirect_uri: string}
     */
    private function configuration(): array
    {
        $record = $this->settings->get('google');
        $credentials = $record?->credentials ?? [];
        $options = $record?->settings ?? [];

        if (! $record?->is_enabled
            || ! filled($credentials['client_id'] ?? null)
            || ! filled($credentials['client_secret'] ?? null)
            || ! filled($options['redirect_uri'] ?? null)
        ) {
            throw new RuntimeException('Google login is not configured by the administrator.');
        }

        return [
            'client_id' => $credentials['client_id'],
            'client_secret' => $credentials['client_secret'],
            'redirect_uri' => $options['redirect_uri'],
        ];
    }

    private function stateKey(string $state): string
    {
        return "google-auth.state.{$state}";
    }
}
