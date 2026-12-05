<?php

namespace App\Filament\Resources\CourierShipments\Pages;

use App\Filament\Resources\CourierShipments\CourierShipmentResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCourierShipments extends ManageRecords
{
    protected static string $resource = CourierShipmentResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
