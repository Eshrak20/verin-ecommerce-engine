<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Services\Rbac\PermissionSyncService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    /** @var array<int, string> */
    private array $permissionNames = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->permissionNames = $this->permissionNamesFromData($data);

        unset($data['permission_groups']);

        $data['guard_name'] = config('rbac.guard');

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->record->name === config('rbac.super_admin_role')) {
            return;
        }

        $this->record->syncPermissions($this->permissionNames);
    }

    /**
     * @return array<int, string>
     */
    private function permissionNamesFromData(array $data): array
    {
        return collect($data['permission_groups'] ?? [])
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh_permissions')
                ->label('Refresh')
                ->color('gray')
                ->action(function (PermissionSyncService $syncService): void {
                    $result = $syncService->sync(apply: true);

                    Notification::make()
                        ->title('Permissions refreshed')
                        ->body(count($result['created']) . ' new permission(s) created. ' . count($result['permissions']) . ' permission(s) discovered.')
                        ->success()
                        ->send();
                    if ($this->record?->exists) {
                        $this->redirect(
                            RoleResource::getUrl('edit', ['record' => $this->record]),
                            navigate: false,
                        );
                    } else {
                        $this->redirect(
                            RoleResource::getUrl('create'),
                            navigate: false,
                        );
                    }
                }),


        ];
    }
}
