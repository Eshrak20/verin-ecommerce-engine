<?php

namespace App\Filament\Resources\FraudProviders\Pages;

use App\Filament\Resources\FraudProviders\FraudProviderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFraudProviders extends ListRecords
{
    protected static string $resource = FraudProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
