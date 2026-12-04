<?php

namespace App\Filament\Resources\InventoryReservations;

use App\Filament\Resources\Concerns\RequiresResourcePermission;
use App\Filament\Resources\InventoryReservations\Pages\CreateInventoryReservation;
use App\Filament\Resources\InventoryReservations\Pages\EditInventoryReservation;
use App\Filament\Resources\InventoryReservations\Pages\ListInventoryReservations;
use App\Filament\Resources\InventoryReservations\Schemas\InventoryReservationForm;
use App\Filament\Resources\InventoryReservations\Tables\InventoryReservationsTable;
use App\Models\InventoryReservation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InventoryReservationResource extends Resource
{
    use RequiresResourcePermission;

    protected static ?string $permissionResource = 'inventory_reservations';

    protected static ?string $model = InventoryReservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLockClosed;

    protected static string|\UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return InventoryReservationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryReservationsTable::configure($table);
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
            'index' => ListInventoryReservations::route('/'),
            'create' => CreateInventoryReservation::route('/create'),
            'edit' => EditInventoryReservation::route('/{record}/edit'),
        ];
    }
}
