<?php

namespace App\Support\Rbac;

use App\Models\User;

class AuthorizesPermissions
{
    public static function check(?User $user, string $permission): bool
    {
        if (! $user instanceof User) {
            return false;
        }

        if ($user->hasRole(config('rbac.super_admin_role'))) {
            return true;
        }

        return $user->can($permission);
    }
}
