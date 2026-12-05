<?php

namespace App\Filament\Resources\FraudProviders;

use App\Filament\Resources\FraudProviders\Pages\CreateFraudProvider;
use App\Filament\Resources\FraudProviders\Pages\EditFraudProvider;
use App\Filament\Resources\FraudProviders\Pages\ListFraudProviders;
use App\Filament\Resources\FraudProviders\Schemas\FraudProviderForm;
use App\Filament\Resources\FraudProviders\Tables\FraudProvidersTable;
use App\Models\FraudProvider;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FraudProviderResource extends Resource
{
    protected static ?string $model = FraudProvider::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'System Settings';

    protected static ?int $navigationSort = 35;

    public static function form(Schema $schema): Schema
    {
        return FraudProviderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FraudProvidersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFraudProviders::route('/'),
            'create' => CreateFraudProvider::route('/create'),
            'edit' => EditFraudProvider::route('/{record}/edit'),
        ];
    }
}
