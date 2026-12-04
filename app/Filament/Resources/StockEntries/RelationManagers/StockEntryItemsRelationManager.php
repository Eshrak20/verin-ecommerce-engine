<?php

namespace App\Filament\Resources\StockEntries\RelationManagers;

use App\Filament\Resources\StockEntries\Schemas\StockEntryItemForm;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockEntryItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Stock Items';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Stock Items')
            ->description(
                'Products and variants received in this stock entry.'
            )
            ->modifyQueryUsing(
                fn ($query) => $query->with([
                    'variant.product',
                    'variant.unit',
                ])
            )
            ->columns([
                TextColumn::make('variant.product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('variant.sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->badge(),

                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->numeric(decimalPlaces: 3)
                    ->suffix(
                        fn ($record): ?string =>
                            $record->variant?->unit?->symbol
                    )
                    ->sortable()
                    ->alignRight(),

                TextColumn::make('unit_cost')
                    ->label('Unit Cost')
                    ->money('BDT')
                    ->sortable()
                    ->alignRight(),

                TextColumn::make('total_cost')
                    ->label('Total')
                    ->money('BDT')
                    ->sortable()
                    ->weight('bold')
                    ->alignRight(),

                TextColumn::make('notes')
                    ->label('Notes')
                    ->placeholder('—')
                    ->limit(50)
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->form(
                        StockEntryItemForm::schema()
                    )
                    ->visible(
                        fn (): bool =>
                            $this->getOwnerRecord()->status === 'draft'
                    ),

                DeleteAction::make()
                    ->visible(
                        fn (): bool =>
                            $this->getOwnerRecord()->status === 'draft'
                    ),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Item')
                    ->icon('heroicon-o-plus')
                    ->form(
                        StockEntryItemForm::schema()
                    )
                    ->mutateFormDataUsing(
                        function (array $data): array {
                            if (empty($data['total_cost'])) {
                                $data['total_cost'] =
                                    (float) ($data['quantity'] ?? 0)
                                    * (float) ($data['unit_cost'] ?? 0);
                            }

                            return $data;
                        }
                    )
                    ->visible(
                        fn (): bool =>
                            $this->getOwnerRecord()->status === 'draft'
                    ),
            ])
            ->defaultSort('created_at', 'asc')
            ->defaultPaginationPageOption(10)
            ->paginationPageOptions([
                10,
                25,
                50,
            ])
            ->striped();
    }
}