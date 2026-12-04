<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Support\Rbac\RolePermissionHelper;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Spatie\Permission\Models\Role;

class RoleDetailsSection
{
    public static function make(): Section
    {
        return Section::make('Role Details')
            ->schema([
                TextInput::make('name')
                    ->label('Role Name')
                    ->placeholder('e.g. Inventory Manager')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled(
                        fn (?Role $record): bool =>
                            RolePermissionHelper::isSuperAdmin($record)
                    ),

                Hidden::make('guard_name')
                    ->default(config('rbac.guard')),
            ]);
    }
}
