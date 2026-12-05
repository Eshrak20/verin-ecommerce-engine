<?php

namespace App\Filament\Resources\InventoryReservations\Schemas;

use Filament\Schemas\Schema;

class InventoryReservationEditForm
{
    public static function configure(Schema $schema): Schema
    {
        return InventoryReservationForm::configure($schema, isEditing: true);
    }
}
