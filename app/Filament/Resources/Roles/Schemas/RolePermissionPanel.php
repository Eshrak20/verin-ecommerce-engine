<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

class RolePermissionPanel
{
    public static function make(): Section
    {
        return Section::make('Permission Management')
            ->icon('heroicon-o-key')
            ->schema([
                Grid::make([
                    'default' => 1,
                    'md' => 3,
                ])
                    ->schema(
                        PermissionNavigation::components()
                    )
                    ->columnSpanFull(),

                ...PermissionModuleSections::make(),
            ])
            ->id('role-permissions')
            ->columnSpanFull();
    }
}