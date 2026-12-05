<?php

namespace App\Filament\Resources\InventoryReservations\Pages;

use App\Filament\Resources\InventoryReservations\InventoryReservationResource;
use App\Filament\Resources\InventoryReservations\Schemas\InventoryReservationEditForm;
use App\Filament\Resources\Pages\BaseEditRecord;
use Filament\Actions\DeleteAction;
use Filament\Schemas\Schema;

class EditInventoryReservation extends BaseEditRecord
{
    protected static string $resource = InventoryReservationResource::class;

    public function form(Schema $schema): Schema
    {
        return InventoryReservationEditForm::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
