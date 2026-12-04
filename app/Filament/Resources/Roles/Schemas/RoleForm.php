<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make([
                'default' => 1,
                'md' => 2,
            ])
                ->schema([
                    RoleDetailsSection::make(),
                    PermissionStatistics::make(),
                ])
                ->columnSpanFull(),

            RolePermissionPanel::make(),
        ]);
    }
}
