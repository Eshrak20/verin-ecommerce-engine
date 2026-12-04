<?php

namespace App\Filament\Resources\FlashSales\RelationManagers;

use App\Filament\Resources\FlashSales\Schemas\FlashSale\FlashSalePriceField;
use App\Filament\Resources\FlashSales\Schemas\FlashSale\FlashSaleQuantityField;
use App\Models\Variant;
use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FlashSaleVariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $title = 'Flash Sale Variants';

    protected static ?string $recordTitleAttribute = 'sku';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            FlashSalePriceField::make(),
            FlashSaleQuantityField::make(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) => $query->reorder()
            )
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(
                        query: fn(Builder $query, string $direction) =>
                        $query->orderBy('products.name', $direction)
                    ),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable(
                        query: fn(Builder $query, string $direction) =>
                        $query->orderBy('variants.sku', $direction)
                    )
                    ->copyable(),

                TextColumn::make('pivot.sale_price')
                    ->label('Flash Sale Price')
                    ->money('BDT')
                    ->sortable(
                        query: fn(Builder $query, string $direction) =>
                        $query->orderBy(
                            'flash_sale_variants.sale_price',
                            $direction
                        )
                    ),

                TextColumn::make('pivot.quantity_limit')
                    ->label('Quantity Limit')
                    ->placeholder('Unlimited')
                    ->sortable(
                        query: fn(Builder $query, string $direction) =>
                        $query->orderBy(
                            'flash_sale_variants.quantity_limit',
                            $direction
                        )
                    ),

                TextColumn::make('pivot.sold_quantity')
                    ->label('Sold')
                    ->numeric(),

                TextColumn::make('sale_price')
                    ->label('Regular Sale Price')
                    ->money('BDT')
                    ->sortable(
                        query: fn(Builder $query, string $direction) =>
                        $query->orderBy('variants.sale_price', $direction)
                    ),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Add Variant')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Add Product Variant')
                    ->recordSelectSearchColumns([
                        'sku',
                        'product.name',
                    ])
                    ->recordSelect(
                        fn(Select $select) => $select
                            ->placeholder('Type product name or SKU to search...')
                            ->searchable()
                            ->searchDebounce(400)
                            ->getSearchResultsUsing(
                                fn(string $search): array => Variant::query()
                                    ->where(function (Builder $query) use ($search) {
                                        $query
                                            ->where('sku', 'like', "%{$search}%")
                                            ->orWhereHas(
                                                'product',
                                                fn(Builder $productQuery) => $productQuery
                                                    ->where('name', 'like', "%{$search}%")
                                            );
                                    })
                                    ->with('product')
                                    ->limit(20)
                                    ->get()
                                    ->mapWithKeys(fn(Variant $variant) => [
                                        $variant->id => (
                                            ($variant->product?->name ?? 'Unknown Product')
                                            . ' — '
                                            . $variant->sku
                                        ),
                                    ])
                                    ->all()
                            )
                            ->getOptionLabelUsing(
                                fn($value): ?string => ($variant = $value
                                    ? Variant::query()->with('product')->find($value)
                                    : null)
                                    ? (($variant->product?->name ?? 'Unknown Product')
                                        . ' — ' . $variant->sku)
                                    : null
                            )
                    )
                    ->form(fn(AttachAction $action): array => [
                        $action->getRecordSelect(),
                        FlashSalePriceField::make(),
                        FlashSaleQuantityField::make(),
                    ]),
            ])
            ->recordActions([
                Action::make('editFlashSale')
                    ->label('Edit Sale')
                    ->icon('heroicon-o-pencil-square')
                    ->fillForm(fn(Variant $record): array => [
                        'sale_price' => $record->pivot->sale_price,
                        'quantity_limit' => $record->pivot->quantity_limit,
                    ])
                    ->schema([
                        FlashSalePriceField::make(),
                        FlashSaleQuantityField::make(),
                    ])
                    ->action(function (
                        Variant $record,
                        array $data
                    ): void {
                        $this->getOwnerRecord()
                            ->variants()
                            ->updateExistingPivot(
                                $record->getKey(),
                                [
                                    'sale_price' => $data['sale_price'],
                                    'quantity_limit' =>
                                    $data['quantity_limit'] ?? null,
                                ],
                            );
                    }),

                DetachAction::make()
                    ->label('Remove')
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make()
                        ->label('Remove Selected')
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('variants.id', 'desc')
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
