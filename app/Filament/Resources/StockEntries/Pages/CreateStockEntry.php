<?php

namespace App\Filament\Resources\StockEntries\Pages;

use App\Filament\Resources\StockEntries\Schemas\StockEntryCreateForm;
use App\Filament\Resources\StockEntries\StockEntryResource;
use Filament\Actions\Action;
use App\Filament\Resources\Pages\BaseCreateRecord;
use Filament\Schemas\Schema;

class CreateStockEntry extends BaseCreateRecord
{
    protected static string $resource = StockEntryResource::class;

    public function form(Schema $schema): Schema
    {
        return StockEntryCreateForm::configure($schema);
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Save Draft')
            ->icon('heroicon-o-document');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        return $data;
    }
}