<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_permissions_sync_previews_without_creating_permissions(): void
    {
        Artisan::call('permissions:sync');

        $this->assertSame(0, Permission::query()->count());
        $this->assertStringContainsString('Previewing RBAC permission sync', Artisan::output());
    }

    public function test_permissions_sync_apply_creates_missing_permissions_idempotently(): void
    {
        Artisan::call('permissions:sync', ['--apply' => true]);
        Artisan::call('permissions:sync', ['--apply' => true]);

        $this->assertDatabaseHas('permissions', [
            'name' => 'users.assign_roles',
            'guard_name' => 'web',
        ]);
        $this->assertSame(count(config('rbac.manual_permissions')), Permission::query()->count());
    }

    public function test_database_seeder_creates_the_configured_super_admin(): void
    {
        config([
            'rbac.admin.email' => 'eshrakg62@gmail.com',
            'rbac.admin.name' => 'Admin',
            'rbac.admin.password' => 'password',
        ]);

        Artisan::call('permissions:sync', ['--apply' => true]);
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\AdminSeeder', '--force' => true]);

        $admin = User::query()->where('email', 'eshrakg62@gmail.com')->firstOrFail();

        $this->assertTrue($admin->is_active);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue($admin->hasRole(config('rbac.super_admin_role')));
    }

    public function test_managed_unmapped_routes_fail_sync_until_explicitly_mapped(): void
    {
        Route::get('/_test/reports/export', fn () => 'ok')->name('admin.api.reports.export');

        Artisan::call('permissions:sync');

        $this->assertSame(1, Artisan::call('permissions:sync'));
        $this->assertStringContainsString('admin.api.reports.export', Artisan::output());
    }

    public function test_user_requires_permission_for_filament_panel_access(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));

        Permission::create(['name' => 'admin.access', 'guard_name' => 'web']);
        $user->givePermissionTo('admin.access');

        $this->assertTrue($user->refresh()->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_super_admin_role_can_access_panel_without_direct_permissions(): void
    {
        $role = Role::create(['name' => config('rbac.super_admin_role'), 'guard_name' => 'web']);
        $user = User::factory()->create();

        $user->assignRole($role);

        $this->assertTrue($user->refresh()->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_signup_cannot_assign_roles_from_payload(): void
    {
        Role::create(['name' => config('rbac.super_admin_role'), 'guard_name' => 'web']);

        $response = $this->postJson('/api/v1/auth/signup', [
            'name' => 'New Customer',
            'email' => 'customer@example.com',
            'phone' => '01700000000',
            'password' => 'password',
            'password_confirmation' => 'password',
            'roles' => [config('rbac.super_admin_role')],
        ], [
            'api_token' => 'test-api-token',
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseMissing('model_has_roles', [
            'model_type' => User::class,
        ]);
    }

    public function test_permission_middleware_blocks_users_without_required_permission(): void
    {
        Route::middleware(['api', 'auth:sanctum', 'permission:orders.view'])
            ->get('/_test/orders', fn () => response()->json(['ok' => true]));

        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/_test/orders')->assertForbidden();
    }
}
