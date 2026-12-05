<?php

namespace App\Filament\Resources\IntegrationSettings\Pages;

use App\Filament\Resources\IntegrationSettings\IntegrationSettingResource;
use App\Services\Notification\FirebaseServiceAccountStorage;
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

        if (($data['key'] ?? null) === 'firebase' && filled($submitted['firebase_service_account_path'] ?? null)) {
            app(FirebaseServiceAccountStorage::class)->encryptUploadedFile($submitted['firebase_service_account_path']);
        }

        $data['credentials'] = array_merge(
            $existing,
            array_filter(
                $submitted,
                fn ($value) => is_string($value) && $value !== ''
            )
        );
        unset($data['credentials']['firebase_server_key']);

        return $data;
    }
}
