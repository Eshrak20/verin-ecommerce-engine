<?php

namespace App\Filament\Resources\FraudProviders\Pages;

use App\Filament\Resources\FraudProviders\FraudProviderResource;
use Filament\Resources\Pages\EditRecord;

class EditFraudProvider extends EditRecord
{
    protected static string $resource = FraudProviderResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (empty($data['credentials']['api_key'] ?? null)) {
            unset($data['credentials']);
        }

        return $data;
    }
}
