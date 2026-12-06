<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Services\Integration\IntegrationSettingsService;
use Filament\Facades\Filament;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'provider' => ['required', 'string', Rule::in(['firebase', 'telegram'])],
            'token' => ['required', 'string', 'max:500'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:30'],
        ]);

        $subscription = PushSubscription::query()->updateOrCreate(
            ['provider' => $data['provider'], 'token' => $data['token']],
            [...$data, 'user_id' => $request->user()->id, 'last_used_at' => now()],
        );

        return $this->response(true, 'Push subscription registered successfully.', 201, $subscription);
    }

    public function storeWeb(Request $request): JsonResponse
    {
        abort_unless($request->user()?->canAccessPanel(Filament::getPanel('admin')), 403);

        return $this->store($request);
    }

    public function destroy(Request $request, PushSubscription $subscription): JsonResponse
    {
        abort_unless($subscription->user_id === $request->user()->id, 403);
        $subscription->delete();

        return $this->response(true, 'Push subscription removed successfully.');
    }

    public function firebaseConfig(IntegrationSettingsService $settings): JsonResponse
    {
        $credentials = $settings->notificationCredentials();
        $options = $settings->notificationSettings();

        return $this->response(true, 'Firebase configuration retrieved successfully.', 200, [
            'enabled' => $settings->enabled('firebase')
                && filled($credentials['firebase_api_key'] ?? null),
            'api_key' => $credentials['firebase_api_key'] ?? null,
            'auth_domain' => $options['firebase_auth_domain'] ?? null,
            'project_id' => $credentials['firebase_project_id'] ?? null,
            'storage_bucket' => $options['firebase_storage_bucket'] ?? null,
            'messaging_sender_id' => $credentials['firebase_messaging_sender_id'] ?? null,
            'app_id' => $credentials['firebase_app_id'] ?? null,
            'vapid_public_key' => $credentials['firebase_vapid_public_key'] ?? null,
        ]);
    }
}
