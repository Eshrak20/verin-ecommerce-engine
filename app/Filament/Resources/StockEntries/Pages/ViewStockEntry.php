<?php

namespace App\Filament\Resources\StockEntries\Pages;

use App\Filament\Resources\StockEntries\Schemas\StockEntryViewSchema;
use App\Filament\Resources\StockEntries\StockEntryResource;
use App\Models\StockEntry;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewStockEntry extends ViewRecord
{
    protected static string $resource = StockEntryResource::class;

    public function infolist(Schema $schema): Schema
    {
        return StockEntryViewSchema::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')
                ->label('PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->visible(
                    fn(StockEntry $record): bool =>
                    $record->status === 'posted'
                )
                ->url(
                    fn(StockEntry $record): string =>
                    route(
                        'stock-entries.invoice',
                        ['stockEntry' => $record]
                    )
                )
                ->openUrlInNewTab(),

            Action::make('stockAdjustment')
                ->label('Stock Adjustment')
                ->icon('heroicon-o-adjustments-horizontal')
                ->color('warning')
                ->url(
                    fn(StockEntry $record): string =>
                    \App\Filament\Resources\StockAdjustments\StockAdjustmentResource::getUrl(
                        'create',
                        ['stock_entry_id' => $record->id]
                    )
                ),
        ];
    }
}
