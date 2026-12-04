<?php

namespace App\Filament\Resources\AutomationSettings\Pages;

use App\Filament\Resources\AutomationSettings\AutomationSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAutomationSetting extends EditRecord
{
    protected static string $resource = AutomationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
