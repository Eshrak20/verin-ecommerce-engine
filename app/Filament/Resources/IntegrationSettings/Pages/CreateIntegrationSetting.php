<?php

namespace App\Filament\Resources\IntegrationSettings\Pages;

use App\Filament\Resources\IntegrationSettings\IntegrationSettingResource;
use App\Services\Notification\FirebaseServiceAccountStorage;
use Filament\Resources\Pages\CreateRecord;

class CreateIntegrationSetting extends CreateRecord
{
    protected static string $resource = IntegrationSettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['key'] ?? null) === 'firebase' && filled($data['credentials']['firebase_service_account_path'] ?? null)) {
            app(FirebaseServiceAccountStorage::class)->encryptUploadedFile($data['credentials']['firebase_service_account_path']);
        }

        $data['credentials'] = array_filter(
            $data['credentials'] ?? [],
            fn ($value) => is_string($value) && $value !== ''
        );
        unset($data['credentials']['firebase_server_key']);

        return $data;
    }
}
