<?php

namespace App\Services\Rbac;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSyncService
{
    public function __construct(private PermissionDiscoveryService $discoveryService) {}

    /**
     * @return array{guard: string, apply: bool, permissions: list<string>, existing: list<string>, missing: list<string>, created: list<string>, routes: list<array{name: string, permission: string}>, excluded: list<string>, unmapped: list<string>}
     */
    public function sync(bool $apply = false): array
    {
        $guard = config('rbac.guard');

        if (! is_string($guard) || $guard === '') {
            throw new InvalidArgumentException('RBAC guard must be configured.');
        }

        $discovered = $this->discoveryService->discover();
        $permissions = $discovered['permissions'];

        $existing = Permission::query()
            ->where('guard_name', $guard)
            ->whereIn('name', $permissions)
            ->pluck('name')
            ->sort()
            ->values()
            ->all();

        $missing = collect($permissions)->diff($existing)->values()->all();
        $created = [];

        if ($apply && $missing !== []) {
            DB::transaction(function () use ($guard, $missing, &$created): void {
                foreach ($missing as $permissionName) {
                    Permission::query()->firstOrCreate([
                        'name' => $permissionName,
                        'guard_name' => $guard,
                    ]);

                    $created[] = $permissionName;
                }
            });
        }

        if ($apply) {
            $this->syncSuperAdminPermissions($guard);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }

        return [
            'guard' => $guard,
            'apply' => $apply,
            'permissions' => $permissions,
            'existing' => $existing,
            'missing' => $missing,
            'created' => $created,
            'routes' => $discovered['routes'],
            'excluded' => $discovered['excluded'],
            'unmapped' => $discovered['unmapped'],
        ];
    }

    private function syncSuperAdminPermissions(string $guard): void
    {
        $roleName = config('rbac.super_admin_role');

        if (! is_string($roleName) || $roleName === '') {
            return;
        }

        $role = Role::query()->firstOrCreate([
            'name' => $roleName,
            'guard_name' => $guard,
        ]);

        $role->syncPermissions(
            Permission::query()
                ->where('guard_name', $guard)
                ->pluck('name')
                ->all()
        );
    }
}
