<?php

namespace App\Filament\Resources\StockAdjustments\Pages;

use App\Filament\Resources\StockAdjustments\Schemas\StockAdjustmentViewSchema;
use App\Filament\Resources\StockAdjustments\StockAdjustmentResource;
use App\Models\StockAdjustment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewStockAdjustment extends ViewRecord
{
    protected static string $resource = StockAdjustmentResource::class;

    public function infolist(Schema $schema): Schema
    {
        return StockAdjustmentViewSchema::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->url(
                    fn (StockAdjustment $record): string => route(
                        'stock-adjustments.pdf',
                        ['stockAdjustment' => $record]
                    )
                )
                ->openUrlInNewTab(),

            EditAction::make()
                ->visible(
                    fn (StockAdjustment $record): bool => $record->status === 'pending'
                ),
        ];
    }
}
