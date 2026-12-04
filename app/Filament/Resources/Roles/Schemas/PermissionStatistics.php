<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Support\Rbac\RolePermissionHelper;
use Filament\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Spatie\Permission\Models\Role;

class PermissionStatistics
{
    public static function make(): Section
    {
        return Section::make()
            ->schema([
                Grid::make(2)
                    ->schema([
                        Placeholder::make('total_permissions')
                            ->label('Total Permissions')
                            ->content(
                                fn (): int => collect(
                                    RolePermissionHelper::permissionNamesByGroup()
                                )
                                    ->flatten()
                                    ->unique()
                                    ->count()
                            ),

                        Placeholder::make('active_permissions')
                            ->label('Selected Permissions')
                            ->content(
                                fn (Get $get): int => collect(
                                    $get('permission_groups') ?? []
                                )
                                    ->flatten()
                                    ->unique()
                                    ->count()
                            ),
                    ]),

                Actions::make([
                    Action::make('select_all_permissions')
                        ->label('Select All')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function (Set $set): void {
                            foreach (
                                RolePermissionHelper::permissionNamesByGroup()
                                as $group => $permissions
                            ) {
                                $set(
                                    'permission_groups.'.$group,
                                    array_values($permissions),
                                );
                            }
                        })
                        ->hidden(
                            fn (?Role $record): bool =>
                                RolePermissionHelper::isSuperAdmin($record)
                        ),

                    Action::make('deselect_all_permissions')
                        ->label('Deselect All')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function (Set $set): void {
                            foreach (
                                RolePermissionHelper::permissionNamesByGroup()
                                as $group => $permissions
                            ) {
                                $set(
                                    'permission_groups.'.$group,
                                    [],
                                );
                            }
                        })
                        ->hidden(
                            fn (?Role $record): bool =>
                                RolePermissionHelper::isSuperAdmin($record)
                        ),
                ])
                    ->columnSpanFull(),
            ]);
    }
}