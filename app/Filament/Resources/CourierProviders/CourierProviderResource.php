<?php

namespace App\Filament\Resources\CourierProviders;

use App\Filament\Resources\CourierProviders\Pages\CreateCourierProvider;
use App\Filament\Resources\CourierProviders\Pages\EditCourierProvider;
use App\Filament\Resources\CourierProviders\Pages\ListCourierProviders;
use App\Filament\Resources\CourierProviders\Schemas\CourierProviderForm;
use App\Filament\Resources\CourierProviders\Tables\CourierProvidersTable;
use App\Models\CourierProvider;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CourierProviderResource extends Resource
{
    protected static ?string $model = CourierProvider::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;
    protected static string|\UnitEnum|null $navigationGroup = 'System Settings';

    protected static ?int $navigationSort = 34;

    public static function form(Schema $schema): Schema
    {
        return CourierProviderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CourierProvidersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCourierProviders::route('/'),
            'create' => CreateCourierProvider::route('/create'),
            'edit' => EditCourierProvider::route('/{record}/edit'),
        ];
    }
}
