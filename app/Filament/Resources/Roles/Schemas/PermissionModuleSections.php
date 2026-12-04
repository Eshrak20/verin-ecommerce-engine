<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Support\Rbac\RolePermissionHelper;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionModuleSections
{
    private const PER_PAGE = 6;

    public static function make(): array
    {
        return [
            Grid::make(2)
                ->schema(
                    fn (Get $get): array => self::modules($get)
                )
                ->columnSpanFull(),
        ];
    }

    private static function modules(Get $get): array
    {
        $groups = RolePermissionHelper::permissionNamesByGroup();

        $sortOrder = PermissionNavigation::sortOrder($get);

        self::sortGroups($groups, $sortOrder);

        $sections = [];
        $search = PermissionNavigation::search($get);
        $page = PermissionNavigation::currentPage($get);

        $moduleIndex = 0;

        foreach ($groups as $group => $permissions) {
            $moduleIndex++;

            $modulePage = (int) ceil(
                $moduleIndex / self::PER_PAGE
            );

            $sections[] = self::module(
                $group,
                $permissions,
                $modulePage,
            );
        }

        return $sections;
    }

 private static function sortGroups(
    array &$groups,
    string $sortOrder,
): void {
    if ($sortOrder === 'name_asc') {
        uksort(
            $groups,
            fn (string $a, string $b): int =>
                strnatcasecmp($a, $b)
        );

        return;
    }

    if ($sortOrder === 'name_desc') {
        uksort(
            $groups,
            fn (string $a, string $b): int =>
                strnatcasecmp($b, $a)
        );

        return;
    }

    $permissions = Permission::query()
        ->where('guard_name', config('rbac.guard'))
        ->get(['name', 'created_at']);

    $moduleDates = [];

    foreach ($permissions as $permission) {
        $group = Str::before($permission->name, '.');
        $date = $permission->created_at;

        if (
            ! array_key_exists($group, $moduleDates)
            || (
                $date !== null
                && (
                    $moduleDates[$group] === null
                    || $date > $moduleDates[$group]
                )
            )
        ) {
            $moduleDates[$group] = $date;
        }
    }

    uksort($groups, function (
        string $a,
        string $b,
    ) use ($moduleDates, $sortOrder): int {
        $dateA = $moduleDates[$a] ?? null;
        $dateB = $moduleDates[$b] ?? null;

        if ($dateA === null && $dateB !== null) {
            return 1;
        }

        if ($dateA !== null && $dateB === null) {
            return -1;
        }

        if ($dateA === null && $dateB === null) {
            return strnatcasecmp($a, $b);
        }

        $comparison = $dateA <=> $dateB;

        if ($sortOrder === 'created_desc') {
            $comparison *= -1;
        }

        return $comparison !== 0
            ? $comparison
            : strnatcasecmp($a, $b);
    });
}

    private static function module(
        string $group,
        array $permissions,
        int $modulePage,
    ): Section {
        return Section::make()
            ->schema([
                CheckboxList::make('permission_groups.'.$group)
                    ->label(RolePermissionHelper::moduleLabel($group))
                    ->options(
                        fn (Get $get): array => self::options(
                            $group,
                            $permissions,
                            PermissionNavigation::search($get),
                        )
                    )
                    ->default(
                        fn (?Role $record): array =>
                            RolePermissionHelper::selectedPermissionsForGroup(
                                $record,
                                $group,
                            )
                    )
                    ->columns(3)
                    ->bulkToggleable()
                    ->live()
                    ->disabled(
                        fn (?Role $record): bool =>
                            RolePermissionHelper::isSuperAdmin($record)
                    ),
            ])
            ->visible(function (Get $get) use (
                $group,
                $permissions,
                $modulePage,
            ): bool {
                $search = PermissionNavigation::search($get);

                if ($search !== '') {
                    return PermissionNavigation::matches(
                        $group,
                        $permissions,
                        $search,
                    ) !== [];
                }

                $page = PermissionNavigation::currentPage($get);

                return $page === 'all'
                    || (int) $page === $modulePage;
            });
    }

    private static function options(
        string $group,
        array $permissions,
        string $search,
    ): array {
        $matches = PermissionNavigation::matches(
            $group,
            $permissions,
            $search,
        );

        $options = [];

        foreach ($matches as $permission) {
            $options[$permission] =
                RolePermissionHelper::permissionLabel($permission);
        }

        return $options;
    }
}