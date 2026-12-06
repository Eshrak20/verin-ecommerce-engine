<?php

namespace App\Services\Notification;

use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FirebaseNotificationService
{
    public function __construct(
        private IntegrationSettingsService $settings,
        private FirebaseServiceAccountStorage $storage,
    ) {}

    public function send(string $token, string $title, string $body, array $data = []): ?bool
    {
        if (! $this->settings->firebaseNotificationsEnabled()) {
            return null;
        }

        $credentials = $this->settings->notificationCredentials();
        if (! filled($credentials['firebase_service_account_path'] ?? null)) {
            return null;
        }

        $projectId = $this->projectId($credentials);
        $response = Http::withToken($this->accessToken($credentials))
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                'message' => [
                    'token' => $token,
                    'notification' => ['title' => $title, 'body' => $body],
                    'data' => collect($data)->map(fn (mixed $value): string => (string) $value)->all(),
                ],
            ]);

        if ($response->failed()) {
            Log::error('Firebase notification delivery failed.', [
                'status' => $response->status(),
                'error' => $response->json('error.message'),
            ]);

            if (in_array($response->status(), [400, 404], true)) {
                return false;
            }

            $response->throw();
        }

        return true;
    }

    /**
     * @return array{project_id: string, message: string}
     */
    public function testConnection(): array
    {
        $credentials = $this->settings->notificationCredentials();
        $projectId = $this->projectId($credentials);
        $accessToken = $this->accessToken($credentials);

        $response = Http::withToken($accessToken)
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                'validate_only' => true,
                'message' => [
                    // Do not use a stored device token here; stale tokens should not make
                    // a valid Firebase credential test fail with INVALID_ARGUMENT.
                    'topic' => 'firebaseconnectiontest',
                    'notification' => [
                        'title' => 'Connection test',
                        'body' => 'This request was validated only and was not delivered.',
                    ],
                ],
            ]);

        if ($response->failed()) {
            $error = $response->json('error', []);
            $message = is_array($error) && filled($error['message'] ?? null)
                ? (string) $error['message']
                : 'Firebase rejected the validation request.';
            $status = is_array($error) && filled($error['status'] ?? null)
                ? " [{$error['status']}]"
                : '';

            throw new RuntimeException("{$message}{$status}");
        }

        return [
            'project_id' => $projectId,
            'message' => 'Firebase credentials and messaging permissions are valid. Device tokens are checked only when delivering a real notification.',
        ];
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function projectId(array $credentials): string
    {
        $serviceAccount = $this->serviceAccount($credentials);

        return (string) ($serviceAccount['project_id'] ?? $credentials['firebase_project_id'] ?? throw new RuntimeException(
            'Firebase service-account JSON does not contain a project_id.'
        ));
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function accessToken(array $credentials): string
    {
        return Cache::remember('firebase.notifications.access_token', now()->addMinutes(50), function () use ($credentials): string {
            $serviceAccount = $this->serviceAccount($credentials);
            $issuedAt = now()->timestamp;
            $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
            $claims = $this->base64UrlEncode(json_encode([
                'iss' => $serviceAccount['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $issuedAt,
                'exp' => $issuedAt + 3600,
            ], JSON_THROW_ON_ERROR));
            $unsignedToken = "{$header}.{$claims}";

            if (! openssl_sign($unsignedToken, $signature, $serviceAccount['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Unable to sign the Firebase service-account assertion.');
            }

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => "{$unsignedToken}.{$this->base64UrlEncode($signature)}",
            ])->throw();

            return (string) $response->json('access_token');
        });
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array<string, mixed>
     */
    private function serviceAccount(array $credentials): array
    {
        $path = $credentials['firebase_service_account_path'] ?? null;

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Firebase service-account JSON has not been configured.');
        }

        $serviceAccount = json_decode($this->storage->read($path), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($serviceAccount) || ! filled($serviceAccount['client_email'] ?? null) || ! filled($serviceAccount['private_key'] ?? null)) {
            throw new RuntimeException('The Firebase service-account JSON is invalid.');
        }

        return $serviceAccount;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
