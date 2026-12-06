<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = config('rbac.admin.email');
        $adminName = config('rbac.admin.name');
        $adminPassword = config('rbac.admin.password');

        $admin = User::query()->firstOrNew([
            'email' => $adminEmail,
        ]);

        $admin->fill([
            'name' => $adminName,
            'email' => $adminEmail,
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        if (! $admin->exists) {
            $admin->password = Hash::make($adminPassword);
        }

        $admin->save();

        if (! Schema::hasTable('roles')) {
            return;
        }

        foreach (config('rbac.default_roles', []) as $roleName) {
            Role::query()->firstOrCreate([
                'name' => $roleName,
                'guard_name' => config('rbac.guard'),
            ]);
        }

        $role = Role::query()->firstOrCreate([
            'name' => config('rbac.super_admin_role'),
            'guard_name' => config('rbac.guard'),
        ]);

        $admin->assignRole($role);

        $this->syncSuperAdminPermissions($role);
        $this->removeLegacySuperAdminRole($role);
    }

    private function syncSuperAdminPermissions(Role $role): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $role->syncPermissions(
            Permission::query()
                ->where('guard_name', config('rbac.guard'))
                ->pluck('name')
                ->all()
        );
    }

    private function removeLegacySuperAdminRole(Role $currentRole): void
    {
        $legacyRole = Role::query()
            ->where('name', 'super-admin')
            ->where('guard_name', config('rbac.guard'))
            ->first();

        if (! $legacyRole instanceof Role || $legacyRole->is($currentRole)) {
            return;
        }

        DB::table('model_has_roles')
            ->where('role_id', $legacyRole->getKey())
            ->orderBy('model_type')
            ->orderBy('model_id')
            ->get(['model_type', 'model_id'])
            ->each(function ($assignment) use ($currentRole): void {
                DB::table('model_has_roles')->updateOrInsert([
                    'role_id' => $currentRole->getKey(),
                    'model_type' => $assignment->model_type,
                    'model_id' => $assignment->model_id,
                ]);
            });

        DB::table('roles')->where('id', $legacyRole->getKey())->delete();
    }
}
