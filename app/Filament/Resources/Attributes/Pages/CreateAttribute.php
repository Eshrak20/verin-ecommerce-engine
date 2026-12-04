<?php

namespace App\Filament\Resources\Attributes\Pages;

use App\Filament\Resources\Attributes\AttributeResource;
use App\Services\AttributeValueService;
use App\Filament\Resources\Pages\BaseCreateRecord;

class CreateAttribute extends BaseCreateRecord
{
    protected static string $resource = AttributeResource::class;

    protected array $valueGroups = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->valueGroups = $data['value_groups'] ?? [];

        unset($data['value_groups']);

        return $data;
    }

    protected function afterCreate(): void
    {
        app(AttributeValueService::class)->create(
            $this->record,
            $this->valueGroups
        );
    }
}