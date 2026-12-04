<?php

namespace App\Support\Rbac;

use Illuminate\Support\Facades\Schema as SchemaFacade;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionHelper
{
    /**
     * Get permissions grouped by module.
     *
     * @return array<string, array<int, string>>
     */
    public static function permissionNamesByGroup(): array
    {
        if (! SchemaFacade::hasTable('permissions')) {
            return [];
        }

        return Permission::query()
            ->where('guard_name', config('rbac.guard'))
            ->orderBy('name')
            ->pluck('name')
            ->groupBy(
                fn (string $permission): string =>
                    Str::before($permission, '.')
            )
            ->map(
                fn ($permissions): array =>
                    $permissions->values()->all()
            )
            ->all();
    }

    /**
     * Get selected permissions for a module.
     *
     * @return array<int, string>
     */
    public static function selectedPermissionsForGroup(
        ?Role $record,
        string $group
    ): array {
        if (! $record instanceof Role) {
            return [];
        }

        return $record->permissions
            ->pluck('name')
            ->filter(
                fn (string $permission): bool =>
                    Str::before($permission, '.') === $group
            )
            ->values()
            ->all();
    }

    public static function moduleLabel(string $group): string
    {
        return Str::of($group)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    public static function permissionLabel(string $permission): string
    {
        return Str::of(Str::after($permission, '.'))
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    public static function isSuperAdmin(?Role $record): bool
    {
        return $record?->name === config('rbac.super_admin_role');
    }
}
