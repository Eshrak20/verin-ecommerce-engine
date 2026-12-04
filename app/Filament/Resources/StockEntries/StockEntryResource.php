<?php

namespace App\Filament\Resources\StockEntries;

use App\Filament\Resources\Concerns\RequiresResourcePermission;
use App\Filament\Resources\StockEntries\Pages\CreateStockEntry;
use App\Filament\Resources\StockEntries\Pages\EditStockEntry;
use App\Filament\Resources\StockEntries\Pages\ListStockEntries;
use App\Filament\Resources\StockEntries\Pages\ViewStockEntry;
use App\Filament\Resources\StockEntries\RelationManagers\StockEntryItemsRelationManager;
use App\Filament\Resources\StockEntries\Tables\StockEntriesTable;
use App\Models\StockEntry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StockEntryResource extends Resource
{
    use RequiresResourcePermission;

    protected static ?string $permissionResource = 'stock_entries';

    protected static ?string $model = StockEntry::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedArchiveBoxArrowDown;

    protected static string|\UnitEnum|null $navigationGroup =
        'Inventory Management';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return StockEntriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            StockEntryItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockEntries::route('/'),
            'create' => CreateStockEntry::route('/create'),
            'view' => ViewStockEntry::route('/{record}'),
            'edit' => EditStockEntry::route('/{record}/edit'),
        ];
    }
}
