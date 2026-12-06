Super Admin create in Fresh DB 

1. php artisan permissions:sync --apply
2. php artisan tinker
Then giving thease 3 lines code one by one

$user = App\Models\User::where('email', 'admin@example.com')->firstOrFail();
$user->assignRole(config('rbac.super_admin_role'));
$user->forceFill(['is_active' => true, 'email_verified_at' => now()])->save();

then exit



php artisan permissions:sync --apply
php artisan db:seed --force