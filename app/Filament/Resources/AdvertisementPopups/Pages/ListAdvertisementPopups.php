<?php

namespace App\Filament\Resources\AdvertisementPopups\Pages;

use App\Filament\Resources\AdvertisementPopups\AdvertisementPopupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdvertisementPopups extends ListRecords
{
    protected static string $resource = AdvertisementPopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
