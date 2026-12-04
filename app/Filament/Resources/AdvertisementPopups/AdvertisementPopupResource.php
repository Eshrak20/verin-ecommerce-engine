<?php

namespace App\Filament\Resources\AdvertisementPopups;

use App\Filament\Resources\AdvertisementPopups\Pages\CreateAdvertisementPopup;
use App\Filament\Resources\AdvertisementPopups\Pages\EditAdvertisementPopup;
use App\Filament\Resources\AdvertisementPopups\Pages\ListAdvertisementPopups;
use App\Filament\Resources\AdvertisementPopups\Schemas\AdvertisementPopupForm;
use App\Filament\Resources\AdvertisementPopups\Tables\AdvertisementPopupsTable;
use App\Filament\Resources\Concerns\RequiresResourcePermission;
use App\Models\AdvertisementPopup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdvertisementPopupResource extends Resource
{
    use RequiresResourcePermission;

    protected static ?string $permissionResource = 'advertisement_popups';

    protected static ?string $model = AdvertisementPopup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Storefront Configuration';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AdvertisementPopupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdvertisementPopupsTable::configure($table);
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
            'index' => ListAdvertisementPopups::route('/'),
            'create' => CreateAdvertisementPopup::route('/create'),
            'edit' => EditAdvertisementPopup::route('/{record}/edit'),
        ];
    }
}
