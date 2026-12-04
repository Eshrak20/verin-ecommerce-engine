<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Support\Rbac\RolePermissionHelper;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

class PermissionNavigation
{
    private const PER_PAGE = 6;

    public static function components(): array
    {
        return [
            TextInput::make('permission_search')
                ->label('Search')
                ->placeholder('Search permissions...')
                ->prefixIcon('heroicon-o-magnifying-glass')
                ->live(debounce: 300)
                ->afterStateUpdated(
                    fn ($state, $set) => $set('permission_page', 'all')
                )
                ->dehydrated(false),

            Select::make('permission_page')
                ->label('Modules')
                ->options(fn (): array => self::pageOptions())
                ->default('all')
                ->selectablePlaceholder(false)
                ->live()
                ->dehydrated(false),

            Select::make('permission_sort_order')
                ->label('Sort By')
                ->options([
                    'created_desc' => 'Newest First',
                    'created_asc' => 'Oldest First',
                    'name_asc' => 'A–Z',
                    'name_desc' => 'Z–A',
                ])
                ->default('created_desc')
                ->selectablePlaceholder(false)
                ->live()
                ->dehydrated(false),
        ];
    }

    public static function currentPage(Get $get): string
    {
        return (string) ($get('permission_page') ?? 'all');
    }

    public static function search(Get $get): string
    {
        return mb_strtolower(
            trim((string) $get('permission_search'))
        );
    }

    public static function sortOrder(Get $get): string
    {
        $sort = (string) ($get('permission_sort_order') ?? 'created_desc');

        return in_array($sort, [
            'created_desc',
            'created_asc',
            'name_asc',
            'name_desc',
        ], true) ? $sort : 'created_desc';
    }

    public static function matches(
        string $group,
        array $permissions,
        string $search,
    ): array {
        if ($search === '') {
            return $permissions;
        }

        if (str_contains(mb_strtolower($group), $search)) {
            return $permissions;
        }

        return array_values(array_filter(
            $permissions,
            fn (string $permission): bool =>
                str_contains(mb_strtolower($permission), $search)
                || str_contains(
                    mb_strtolower(
                        RolePermissionHelper::permissionLabel($permission)
                    ),
                    $search,
                ),
        ));
    }

    public static function pageForModule(string $group): int
    {
        $groups = array_keys(
            RolePermissionHelper::permissionNamesByGroup()
        );

        $index = array_search($group, $groups, true);

        return (int) floor(
            max(0, (int) $index) / self::PER_PAGE
        ) + 1;
    }

    private static function pageOptions(): array
    {
        $count = count(
            RolePermissionHelper::permissionNamesByGroup()
        );

        $pages = max(1, (int) ceil($count / self::PER_PAGE));

        $options = [
            'all' => "Show All Modules ({$count})",
        ];

        for ($page = 1; $page <= $pages; $page++) {
            $start = (($page - 1) * self::PER_PAGE) + 1;
            $end = min($page * self::PER_PAGE, $count);

            $options[(string) $page] =
                "Page {$page} — Modules {$start}–{$end}";
        }

        return $options;
    }
}