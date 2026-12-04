<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected function isUserAllowedToAccessPanel(Authenticatable $user): bool
    {
        if (! $user instanceof User) {
            return parent::isUserAllowedToAccessPanel($user);
        }

        if (! (bool) $user->is_active) {
            $this->throwPanelAccessValidationException('Your account is inactive. Please contact an administrator.');
        }

        if ($user->email_verified_at === null) {
            $this->throwPanelAccessValidationException('Your email address is not verified. Please verify your email before accessing the admin panel.');
        }

        if (! $user->hasRole(config('rbac.super_admin_role')) && ! $user->can('admin.access')) {
            $this->throwPanelAccessValidationException('You do not have permission to access the admin panel.');
        }

        return $user->canAccessPanel(Filament::getCurrentOrDefaultPanel());
    }

    private function throwPanelAccessValidationException(string $message): never
    {
        throw ValidationException::withMessages([
            'data.email' => $message,
        ]);
    }
}
