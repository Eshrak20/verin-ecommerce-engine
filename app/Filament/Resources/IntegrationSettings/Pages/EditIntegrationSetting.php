<?php

namespace App\Filament\Resources\IntegrationSettings\Pages;

use App\Filament\Resources\IntegrationSettings\IntegrationSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIntegrationSetting extends EditRecord
{
    protected static string $resource = IntegrationSettingResource::class;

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

        $data['credentials'] = array_merge(
            $existing,
            array_filter(
                $submitted,
                fn($value) => is_string($value) && $value !== ''
            )
        );

        return $data;
    }
}
