<?php

namespace App\Filament\Resources\AdvertisementPopups\Pages;

use App\Filament\Resources\AdvertisementPopups\AdvertisementPopupResource;
use App\Filament\Resources\Pages\BaseEditRecord;
use Filament\Actions\DeleteAction;

class EditAdvertisementPopup extends BaseEditRecord
{
    protected static string $resource = AdvertisementPopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
