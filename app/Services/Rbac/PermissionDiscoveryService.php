<?php

namespace App\Services\Rbac;

use Illuminate\Routing\Route;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PermissionDiscoveryService
{
    /**
     * @return array{permissions: list<string>, routes: list<array{name: string, permission: string}>, excluded: list<string>, unmapped: list<string>}
     */
    public function discover(): array
    {
        $guard = config('rbac.guard');

        if (! is_string($guard) || $guard === '') {
            throw new InvalidArgumentException('RBAC guard must be configured.');
        }

        $manualPermissions = collect(config('rbac.manual_permissions', []))
            ->filter(fn (mixed $permission): bool => is_string($permission) && $permission !== '')
            ->values();

        $routes = collect(RouteFacade::getRoutes())->map(fn (Route $route): ?string => $route->getName())->filter()->values();
        $filamentRouteMappings = $this->filamentResourceRouteMappings($routes);
        $excluded = $routes->filter(fn (string $name): bool => $this->isExcluded($name))->values();
        $eligibleRoutes = $routes
            ->reject(fn (string $name): bool => $this->isExcluded($name))
            ->filter(fn (string $name): bool => $this->hasManagedPrefix($name))
            ->values();

        $mappedRoutes = $eligibleRoutes->map(function (string $name): array {
            return [
                'name' => $name,
                'permission' => $this->permissionForRouteName($name),
            ];
        });

        $unmapped = $mappedRoutes
            ->filter(fn (array $route): bool => $route['permission'] === null)
            ->pluck('name')
            ->values();

        $routeMappings = $mappedRoutes
            ->reject(fn (array $route): bool => $route['permission'] === null)
            ->map(fn (array $route): array => [
                'name' => $route['name'],
                'permission' => $route['permission'],
            ])
            ->values();

        $permissions = $manualPermissions
            ->merge($routeMappings->pluck('permission'))
            ->merge($filamentRouteMappings->pluck('permission'))
            ->unique()
            ->sort()
            ->values();

        return [
            'permissions' => $permissions->all(),
            'routes' => $routeMappings->merge($filamentRouteMappings)->values()->all(),
            'excluded' => $excluded->all(),
            'unmapped' => $unmapped->all(),
        ];
    }

    private function permissionForRouteName(string $routeName): ?string
    {
        $explicitPermission = Arr::get(config('rbac.route_permissions', []), $routeName);

        if (is_string($explicitPermission) && $explicitPermission !== '') {
            return $explicitPermission;
        }

        foreach (config('rbac.managed_route_name_prefixes', []) as $prefix) {
            if (! is_string($prefix) || ! Str::startsWith($routeName, $prefix)) {
                continue;
            }

            $relativeName = Str::after($routeName, $prefix);
            $segments = explode('.', $relativeName);

            if (count($segments) !== 2) {
                return null;
            }

            [$resource, $action] = $segments;
            $permissionAction = Arr::get(config('rbac.resource_actions', []), $action);

            if (! is_string($permissionAction) || $permissionAction === '') {
                return null;
            }

            return $this->permissionName($resource, $permissionAction);
        }

        return null;
    }

    private function permissionName(string $resource, string $action): string
    {
        return Str::of($resource)->replace('-', '_')->snake()->toString().'.'.$action;
    }

    private function hasManagedPrefix(string $routeName): bool
    {
        return collect(config('rbac.managed_route_name_prefixes', []))
            ->contains(fn (mixed $prefix): bool => is_string($prefix) && Str::startsWith($routeName, $prefix));
    }

    private function isExcluded(string $routeName): bool
    {
        return collect(config('rbac.excluded_route_names', []))
            ->contains(fn (mixed $pattern): bool => is_string($pattern) && Str::is($pattern, $routeName));
    }

    /**
     * @return Collection<int, array{name: string, permission: string}>
     */
    private function filamentResourceRouteMappings($routes)
    {
        $prefix = config('rbac.filament_resource_route_prefix', 'filament.admin.resources.');

        if (! is_string($prefix) || $prefix === '') {
            return collect();
        }

        $resourceNames = collect();
        $routeMappings = $routes
            ->filter(fn (string $name): bool => Str::startsWith($name, $prefix))
            ->map(function (string $name) use ($prefix, $resourceNames): ?array {
                $relativeName = Str::after($name, $prefix);
                $segments = explode('.', $relativeName);

                if (count($segments) !== 2) {
                    return null;
                }

                [$resource, $action] = $segments;
                $resourceNames->push($resource);

                $permissionAction = match ($action) {
                    'index', 'view' => 'view',
                    'create' => 'create',
                    'edit' => 'edit',
                    default => null,
                };

                if ($permissionAction === null) {
                    return null;
                }

                return [
                    'name' => $name,
                    'permission' => $this->permissionName($resource, $permissionAction),
                ];
            })
            ->filter()
            ->values();

        $deleteMappings = $resourceNames
            ->unique()
            ->map(fn (string $resource): array => [
                'name' => $prefix.$resource.'.delete',
                'permission' => $this->permissionName($resource, 'delete'),
            ])
            ->values();

        return $routeMappings->merge($deleteMappings)->unique('permission')->values();
    }
}
