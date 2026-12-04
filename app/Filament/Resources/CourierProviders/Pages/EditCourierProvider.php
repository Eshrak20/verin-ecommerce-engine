<?php

namespace App\Filament\Resources\CourierProviders\Pages;

use App\Filament\Resources\CourierProviders\CourierProviderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCourierProvider extends EditRecord
{
    protected static string $resource = CourierProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $existing = $this->record->credentials ?? [];
        $submitted = $data['credentials'] ?? [];

        $data['credentials'] = array_filter(
            array_merge($existing, $submitted),
            fn($value) => $value !== null && $value !== '',
        );

        return $data;
    }
}
