<?php

namespace App\Filament\Resources\CourierProviders\Pages;

use App\Filament\Resources\CourierProviders\CourierProviderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCourierProvider extends CreateRecord
{
    protected static string $resource = CourierProviderResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['credentials'] = array_filter(
            $data['credentials'] ?? [],
            fn($value) => $value !== null && $value !== '',
        );

        return $data;
    }
}
