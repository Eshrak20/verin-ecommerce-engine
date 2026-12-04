<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Services\Rbac\PermissionSyncService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Str;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected ?Alignment $headerActionsAlignment = Alignment::End;

    /** @var array<int, string> */
    private array $permissionNames = [];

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
                        ->body(count($result['created']).' new permission(s) created. '.count($result['permissions']).' permission(s) discovered.')
                        ->success()
                        ->send();

                    $this->redirect(RoleResource::getUrl('edit', ['record' => $this->record]), navigate: false);
                }),

            DeleteAction::make()
                ->hidden(fn (): bool => $this->record->name === config('rbac.super_admin_role')),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['permission_groups'] = $this->permissionGroupsFromRecord();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->permissionNames = $this->permissionNamesFromData($data);

        unset($data['permission_groups']);

        $data['guard_name'] = config('rbac.guard');

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->record->name === config('rbac.super_admin_role')) {
            return;
        }

        $this->record->syncPermissions($this->permissionNames);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function permissionGroupsFromRecord(): array
    {
        return $this->record->permissions
            ->pluck('name')
            ->groupBy(fn (string $permission): string => Str::before($permission, '.'))
            ->map(fn ($permissions): array => $permissions->values()->all())
            ->all();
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
}
