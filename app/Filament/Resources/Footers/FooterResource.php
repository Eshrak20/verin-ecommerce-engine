<?php

namespace App\Filament\Resources\Footers;

use App\Filament\Resources\Concerns\RequiresResourcePermission;
use App\Filament\Resources\Footers\Pages\CreateFooter;
use App\Filament\Resources\Footers\Pages\EditFooter;
use App\Filament\Resources\Footers\Pages\ListFooters;
use App\Filament\Resources\Footers\Schemas\FooterForm;
use App\Filament\Resources\Footers\Tables\FootersTable;
use App\Models\FooterSubcategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FooterResource extends Resource
{
    use RequiresResourcePermission;

    protected static ?string $permissionResource = 'footers';

    protected static ?string $model = FooterSubcategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDown;
    protected static string|\UnitEnum|null $navigationGroup = 'Storefront Configuration';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Footer Items';

    protected static ?string $modelLabel = 'Footer Item';

    protected static ?string $pluralModelLabel = 'Footer Items';

    public static function form(Schema $schema): Schema
    {
        return FooterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FootersTable::configure($table);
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
            'index' => ListFooters::route('/'),
            'create' => CreateFooter::route('/create'),
            'edit' => EditFooter::route('/{record}/edit'),
        ];
    }
}
