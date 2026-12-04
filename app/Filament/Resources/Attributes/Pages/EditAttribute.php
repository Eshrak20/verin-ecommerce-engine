<?php

namespace App\Filament\Resources\Attributes\Pages;

use App\Filament\Resources\Attributes\AttributeResource;
use App\Filament\Resources\Pages\BaseEditRecord;
use App\Services\AttributeValueService;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class EditAttribute extends BaseEditRecord
{
    protected static string $resource = AttributeResource::class;

    protected array $valueGroups = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['value_groups'] = app(AttributeValueService::class)
            ->groupForForm($this->record);

        $data['value_groups'] = collect($data['value_groups'])
            ->map(fn(array $group) => [
                'values' => $group['values'] ?? [],
                'unit_id' => empty($group['unit_id'])
                    ? null
                    : (int) $group['unit_id'],
            ])
            ->values()
            ->toArray();

        return $data;
    }

    protected function beforeSave(): void
    {
        $data = $this->form->getState();
        $valueGroups = $data['value_groups'] ?? [];

        try {
            app(AttributeValueService::class)->validateRemovals(
                $this->record,
                $valueGroups
            );
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Cannot Update Attribute!')
                ->body(
                    $exception->errors()['value_groups'][0]
                        ?? 'One or more attribute values are currently in use by product variants. Remove or update the associated variants first.'
                )
                ->danger()
                ->icon('heroicon-o-shield-exclamation')
                ->persistent()
                ->send();

            $this->halt();
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->valueGroups = collect($data['value_groups'] ?? [])
            ->map(fn(array $group) => [
                'values' => $group['values'] ?? [],
                'unit_id' => empty($group['unit_id'])
                    ? null
                    : (int) $group['unit_id'],
            ])
            ->values()
            ->toArray();

        unset($data['value_groups']);

        return $data;
    }

    protected function afterSave(): void
    {
        app(AttributeValueService::class)->sync(
            $this->record,
            $this->valueGroups
        );
    }
}
