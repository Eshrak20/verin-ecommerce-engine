<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Support\Rbac\RolePermissionHelper;
use Filament\Actions\Action;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Enums\Alignment;
use Spatie\Permission\Models\Role;

class PermissionBulkActions
{
    public static function make(): Actions
    {
        return Actions::make([
            Action::make('select_all_matching')
                ->label('Select All Matching')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->action(function (Get $get, Set $set): void {
                    $groups = RolePermissionHelper::permissionNamesByGroup();
                    $search = PermissionNavigation::search($get);

                    foreach ($groups as $group => $permissions) {
                        $matches = PermissionNavigation::matches(
                            $group,
                            $permissions,
                            $search,
                        );

                        if ($matches === []) {
                            continue;
                        }

                        $path = 'permission_groups.'.$group;
                        $current = $get($path) ?? [];

                        $set($path, array_values(array_unique([
                            ...$current,
                            ...$matches,
                        ])));
                    }
                })
                ->hidden(
                    fn (?Role $record): bool =>
                        RolePermissionHelper::isSuperAdmin($record)
                ),

            Action::make('deselect_all_matching')
                ->label('Deselect All Matching')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->action(function (Get $get, Set $set): void {
                    $groups = RolePermissionHelper::permissionNamesByGroup();
                    $search = PermissionNavigation::search($get);

                    foreach ($groups as $group => $permissions) {
                        $matches = PermissionNavigation::matches(
                            $group,
                            $permissions,
                            $search,
                        );

                        if ($matches === []) {
                            continue;
                        }

                        $path = 'permission_groups.'.$group;
                        $current = $get($path) ?? [];

                        $set($path, array_values(array_diff(
                            $current,
                            $matches,
                        )));
                    }
                })
                ->hidden(
                    fn (?Role $record): bool =>
                        RolePermissionHelper::isSuperAdmin($record)
                ),
        ])
            ->alignment(Alignment::Center)
            ->columnSpanFull();
    }
}