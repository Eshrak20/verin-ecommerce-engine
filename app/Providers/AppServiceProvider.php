<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        RateLimiter::for('auth-sensitive', function (Request $request) {
            $email = $request->string('email')->lower()->toString();
            $limiterKey = $email !== ''
                ? Str::transliterate($email) . '|' . $request->ip()
                : $request->ip();

            return Limit::perMinute(5)->by($request->path() . '|' . $limiterKey);
        });

        //! Replace this example with your actual role/permission check.

        // Gate::define('approve below-cost coupons', function ($user): bool {
        //     return (bool) ($user->is_super_admin ?? false);
        // });
        RateLimiter::for('coupon-validation', function (Request $request) {
            return Limit::perMinute(10)->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip()));
        });
    }
}
