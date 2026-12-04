<?php

namespace App\Filament\Resources\AutomationSettings\Pages;

use App\Filament\Resources\AutomationSettings\AutomationSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAutomationSettings extends ListRecords
{
    protected static string $resource = AutomationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
