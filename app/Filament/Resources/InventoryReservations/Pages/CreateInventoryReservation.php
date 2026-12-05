<?php

namespace App\Filament\Resources\InventoryReservations\Pages;

use App\Filament\Resources\InventoryReservations\InventoryReservationResource;
use App\Filament\Resources\InventoryReservations\Schemas\InventoryReservationCreateForm;
use App\Filament\Resources\Pages\BaseCreateRecord;
use Filament\Schemas\Schema;

class CreateInventoryReservation extends BaseCreateRecord
{
    protected static string $resource = InventoryReservationResource::class;

    public function form(Schema $schema): Schema
    {
        return InventoryReservationCreateForm::configure($schema);
    }
}
