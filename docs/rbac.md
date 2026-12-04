# RBAC Authorization

This project uses Spatie Laravel Permission with the `web` guard for both Filament and Sanctum-backed `User` permission checks.

## Concepts

- `super-admin` is the protected bootstrap role. Policies and Filament resources treat it as an admin role, but the role itself cannot be edited or deleted from the UI.
- `admin.access` controls whether an active, verified user can enter the Filament admin panel.
- Module permissions use `{module}.{action}` names such as `categories.view`, `categories.create`, `users.assign_roles`.
- Customer storefront/auth APIs stay public or customer-authenticated as before. Admin APIs should use `auth:sanctum` plus `permission:{module}.{action}`.

## Sync Workflow

Preview discovered permissions:

```bash
php artisan permissions:sync
```

Create only missing permissions:

```bash
php artisan permissions:sync --apply
```

The sync command is intentionally incremental:

- it creates missing permission rows only when `--apply` is passed;
- it never deletes permissions;
- it never grants permissions to any role;
- it fails if a managed admin route cannot be mapped safely.

## Adding Admin Routes

For conventional admin API routes, name routes like:

```php
Route::get('/orders', [OrderController::class, 'index'])->name('admin.api.orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('admin.api.orders.store');
```

Those become `orders.view` and `orders.create`.

For custom or nested routes, add explicit mappings in `config/rbac.php`:

```php
'route_permissions' => [
    'admin.api.orders.approve' => 'orders.approve',
],
```

## Filament

Access-control UI is under the `Access Control` navigation group:

- Users: manage users, active flag, verification timestamp, and role assignments.
- Roles: manage role names and role permissions.

Run `php artisan permissions:sync --apply` before assigning permissions in Filament.

## Bootstrap Admin

`database/seeders/AdminSeeder.php` creates `admin@example.com` and assigns the configured `super-admin` role after the RBAC tables exist.
