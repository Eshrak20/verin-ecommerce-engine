<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\GoogleAuthService;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class GoogleAuthController extends Controller
{
    public function __construct(
        private readonly GoogleAuthService $googleAuth,
        private readonly AuthService $auth,
        private readonly IntegrationSettingsService $settings,
    ) {}

    public function redirect(): RedirectResponse|JsonResponse
    {
        try {
            return redirect()->away($this->googleAuth->authorizationUrl());
        } catch (RuntimeException $exception) {
            return $this->response(false, $exception->getMessage(), 503);
        }
    }

    public function callback(Request $request): JsonResponse
    {
        $code = $request->string('code')->toString();
        $state = $request->string('state')->toString();

        if ($code === '' || $state === '') {
            return $this->response(false, 'Google authentication was cancelled or is missing required data.', 422);
        }

        try {
            $user = $this->googleAuth->authenticate($code, $state);
            $this->settings->markChecked('google', true);

            return $this->response(true, 'Google login successful.', 200, $this->auth->loginUser($user));
        } catch (RuntimeException $exception) {
            report($exception);

            return $this->response(false, $exception->getMessage(), 422);
        }
    }
}
