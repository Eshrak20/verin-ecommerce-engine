<?php

namespace App\Filament\Resources\StockAdjustments\RelationManagers;

use App\Filament\Resources\StockAdjustments\Schemas\StockAdjustmentItemForm;
use App\Filament\Resources\StockAdjustments\StockAdjustmentResource;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Adjustment Items';

    public function isReadOnly(): bool
    {
        return parent::isReadOnly()
            || $this->getOwnerRecord()->status !== 'pending'
            || ! StockAdjustmentResource::canEdit($this->getOwnerRecord());
    }

    public function table(Table $table): Table
    {
        $stockEntryId = $this->getOwnerRecord()->stock_entry_id;

        return $table
            ->heading('Adjustment Items')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('variant.historicalProduct'))
            ->columns([
                TextColumn::make('variant.historicalProduct.name')->label('Product')->searchable()->sortable()->weight('bold'),
                TextColumn::make('variant.sku')->label('SKU')->searchable()->sortable()->badge()->copyable(),
                TextColumn::make('system_quantity')->label('System Qty')->numeric(decimalPlaces: 3)->sortable(),
                TextColumn::make('actual_quantity')->label('New Qty')->numeric(decimalPlaces: 3)->sortable(),
                TextColumn::make('difference')->numeric(decimalPlaces: 3)->sortable(),
                TextColumn::make('reason')->label('Item Reason')->searchable()->limit(50),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Variant')
                    ->schema(StockAdjustmentItemForm::schema($stockEntryId))
                    ->mutateDataUsing(fn (array $data): array => StockAdjustmentItemForm::itemData($data))
                    ->databaseTransaction()
                    ->before($this->ensurePending(...))
                    ->after(fn () => $this->getOwnerRecord()->touch()),
            ])
            ->recordActions([
                EditAction::make()
                    ->schema(StockAdjustmentItemForm::schema($stockEntryId, isEditing: true))
                    ->mutateRecordDataUsing(function (array $data, StockAdjustmentItem $record): array {
                        $difference = round((float) $record->actual_quantity - (float) $record->system_quantity, 3);
                        $data['adjustment_type'] = $difference < 0 ? 'decrease' : 'increase';
                        $data['adjustment_quantity'] = abs($difference);

                        return $data;
                    })
                    ->mutateDataUsing(fn (array $data, StockAdjustmentItem $record): array => StockAdjustmentItemForm::itemData($data, $record))
                    ->databaseTransaction()
                    ->before($this->ensurePending(...))
                    ->after(fn () => $this->getOwnerRecord()->touch()),

                DeleteAction::make()
                    ->visible(fn (): bool => $this->getOwnerRecord()->items()->count() > 1)
                    ->databaseTransaction()
                    ->before(function (): void {
                        $this->ensurePending();

                        abort_unless($this->getOwnerRecord()->items()->count() > 1, 409, 'Keep at least one variant in the adjustment.');
                    })
                    ->after(fn () => $this->getOwnerRecord()->touch()),
            ])
            ->defaultSort('id')
            ->defaultPaginationPageOption(10)
            ->paginationPageOptions([10, 25, 50])
            ->striped();
    }

    private function ensurePending(): void
    {
        $adjustment = StockAdjustment::query()->lockForUpdate()->findOrFail($this->getOwnerRecord()->getKey());

        abort_unless($adjustment->status === 'pending' && StockAdjustmentResource::canEdit($adjustment), 403);
    }
}
