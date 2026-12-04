<?php

namespace App\Filament\Resources\StockAdjustments\Schemas;

use App\Models\StockEntryItem;
use App\Models\Variant;
use App\Services\StockService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rule;

class StockAdjustmentItemForm
{
    public static function schema(): array
    {
        return [
            Select::make('variant_id')
                ->label('Variant')

                /*
                 * Only show variants that exist inside
                 * the selected Stock Entry.
                 */
                ->options(function (Get $get): array {
                    $stockEntryId = $get('../../stock_entry_id');

                    if (! $stockEntryId) {
                        return [];
                    }

                    return Variant::query()
                        ->whereHas(
                            'stockEntryItems',
                            fn ($query) => $query->where(
                                'stock_entry_id',
                                $stockEntryId
                            )
                        )
                        ->with('product')
                        ->get()
                        ->mapWithKeys(
                            fn (Variant $variant) => [
                                $variant->id =>
                                    "{$variant->product->name} — {$variant->sku}",
                            ]
                        )
                        ->toArray();
                })

                ->searchable()
                ->preload()
                ->required()
                ->live()

                /*
                 * Do not allow selecting a variant that doesn't
                 * belong to the selected Stock Entry.
                 *
                 * This is server-side validation, not just UI filtering.
                 */
                ->rules(function (Get $get): array {
                    $stockEntryId = $get('../../stock_entry_id');

                    if (! $stockEntryId) {
                        return [
                            'required',
                        ];
                    }

                    return [
                        'required',
                        Rule::exists('stock_entry_items', 'variant_id')
                            ->where(
                                fn ($query) => $query->where(
                                    'stock_entry_id',
                                    $stockEntryId
                                )
                            ),
                    ];
                })

                ->disabled(
                    fn (Get $get): bool =>
                    ! $get('../../stock_entry_id')
                )

                ->helperText(
                    fn (Get $get): string =>
                    $get('../../stock_entry_id')
                        ? 'Only variants from the selected stock entry are available.'
                        : 'Select a stock entry first.'
                )

                ->afterStateUpdated(function ($state, $set) {
                    if (! $state) {
                        $set('system_quantity', 0);
                        $set('adjustment_quantity', 0);
                        $set('actual_quantity', 0);
                        $set('difference', 0);

                        return;
                    }

                    $variant = Variant::find($state);

                    if (! $variant) {
                        return;
                    }

                    $systemQuantity = app(StockService::class)
                        ->getStock($variant);

                    $set('system_quantity', $systemQuantity);
                    $set('adjustment_quantity', 0);
                    $set('actual_quantity', $systemQuantity);
                    $set('difference', 0);
                })

                ->columnSpanFull(),

            TextInput::make('system_quantity')
                ->label('System Quantity')
                ->numeric()
                ->disabled()
                ->dehydrated()
                ->default(0)
                ->required(),

            Select::make('adjustment_type')
                ->label('Adjustment Type')
                ->options([
                    'increase' => 'Increase (+)',
                    'decrease' => 'Decrease (-)',
                ])
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $get, $set) {
                    self::calculate($get, $set);
                }),

            TextInput::make('adjustment_quantity')
                ->label('Adjustment Quantity')
                ->numeric()
                ->minValue(1)
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $get, $set) {
                    self::calculate($get, $set);
                }),

            TextInput::make('actual_quantity')
                ->label('New Quantity')
                ->numeric()
                ->disabled()
                ->dehydrated()
                ->default(0)
                ->required(),

            TextInput::make('difference')
                ->label('Difference')
                ->numeric()
                ->disabled()
                ->dehydrated()
                ->default(0)
                ->required(),

            Textarea::make('reason')
                ->label('Item Adjustment Reason')
                ->rows(2)
                ->columnSpanFull()
                ->placeholder(
                    'Why is this stock being adjusted?'
                ),
        ];
    }

    private static function calculate($get, $set): void
    {
        $systemQuantity = (float) ($get('system_quantity') ?? 0);
        $adjustmentQuantity = (float) ($get('adjustment_quantity') ?? 0);
        $type = $get('adjustment_type');

        if (! $type || $adjustmentQuantity < 0) {
            $set('actual_quantity', $systemQuantity);
            $set('difference', 0);

            return;
        }

        if ($type === 'increase') {
            $difference = $adjustmentQuantity;
        } else {
            $difference = -$adjustmentQuantity;
        }

        $actualQuantity = $systemQuantity + $difference;

        // Don't allow negative stock.
        $actualQuantity = max(0, $actualQuantity);

        // Recalculate difference from actual quantity.
        $difference = $actualQuantity - $systemQuantity;

        $set('actual_quantity', $actualQuantity);
        $set('difference', $difference);
    }
}