<?php

namespace App\Filament\Resources\StockEntries\Schemas\Components;

use App\Models\Variant;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class StockEntryItemsTable
{
    public static function make(): Section
    {
        return Section::make('Stock Items')
            ->description(
                'Add the variants and quantities received in this stock entry.'
            )
            ->schema([
                self::repeater(),
            ])
            ->columnSpanFull();
    }

    protected static function repeater(): Repeater
    {
        return Repeater::make('items')
            ->relationship()
            ->table([
                Repeater\TableColumn::make('Variant')
                    ->markAsRequired()
                    ->width('30%'),

                Repeater\TableColumn::make('Quantity')
                    ->markAsRequired()
                    ->width('15%'),

                Repeater\TableColumn::make('Unit')
                    ->width('10%'),

                Repeater\TableColumn::make('Unit Cost')
                    ->markAsRequired()
                    ->width('15%'),

                Repeater\TableColumn::make('Total Cost')
                    ->width('15%'),

                Repeater\TableColumn::make('Notes')
                    ->width('15%'),
            ])
            ->compact()
            ->defaultItems(1)
            ->reorderable(false)
            ->cloneable(false)
            ->schema([
                self::variantField(),
                self::quantityField(),
                VariantUnitField::make(),
                self::unitCostField(),
                self::totalCostField(),
                self::notesField(),
            ])
            ->mutateRelationshipDataBeforeCreateUsing(
                function (array $data): array {
                    $data['total_cost'] =
                        (float) ($data['quantity'] ?? 0)
                        * (float) ($data['unit_cost'] ?? 0);

                    return $data;
                }
            );
    }

    protected static function variantField(): Select
    {
        return Select::make('variant_id')
            ->label('Variant')
            ->options(
                Variant::query()
                    ->whereHas('product')
                    ->with(['product', 'unit'])
                    ->get()
                    ->mapWithKeys(
                        fn (Variant $variant) => [
                            $variant->id => "{$variant->product->name} — {$variant->sku}"
                                .($variant->unit
                                    ? " ({$variant->unit->symbol})"
                                    : ''),
                        ]
                    )
            )
            ->searchable()
            ->preload()
            ->required()
            ->live()
            ->afterStateUpdated(
                function ($state, $set): void {
                    if (! $state) {
                        $set('variant_unit', null);

                        return;
                    }

                    $unitSymbol = Variant::query()
                        ->with('unit')
                        ->find($state)
                        ?->unit
                        ?->symbol;

                    $set('variant_unit', $unitSymbol);
                }
            );
    }

    protected static function quantityField(): TextInput
    {
        return TextInput::make('quantity')
            ->label('Quantity')
            ->numeric()
            ->minValue(0.001)
            ->required()
            ->live();
    }

    protected static function unitCostField(): TextInput
    {
        return TextInput::make('unit_cost')
            ->label('Unit Cost')
            ->numeric()
            ->minValue(0)
            ->required()
            ->live();
    }

    protected static function totalCostField(): TextInput
    {
        return TextInput::make('total_cost')
            ->label('Total Cost')
            ->numeric()
            ->disabled()
            ->dehydrated()
            ->formatStateUsing(
                function ($state, $get) {
                    $quantity = (float) ($get('quantity') ?? 0);
                    $unitCost = (float) ($get('unit_cost') ?? 0);

                    return number_format(
                        $quantity * $unitCost,
                        2,
                        '.',
                        ''
                    );
                }
            )
            ->suffixAction(
                Action::make('calculateTotal')
                    ->label('Calculate')
                    ->icon('heroicon-o-calculator')
                    ->tooltip('Calculate Total Cost')
                    ->action(
                        function ($get, $set): void {
                            $quantity = (float) ($get('quantity') ?? 0);
                            $unitCost = (float) ($get('unit_cost') ?? 0);

                            $set(
                                'total_cost',
                                number_format(
                                    $quantity * $unitCost,
                                    2,
                                    '.',
                                    ''
                                )
                            );
                        }
                    )
            );
    }

    protected static function notesField(): Textarea
    {
        return Textarea::make('notes')
            ->rows(1);
    }
}
