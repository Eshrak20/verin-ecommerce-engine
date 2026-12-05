<?php

namespace App\Filament\Resources\FraudProviders\Pages;

use App\Filament\Resources\FraudProviders\FraudProviderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFraudProvider extends CreateRecord
{
    protected static string $resource = FraudProviderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['credentials'] = array_filter(
            $data['credentials'] ?? [],
            fn ($value): bool => $value !== null && $value !== '',
        );

        return $data;
    }
}
