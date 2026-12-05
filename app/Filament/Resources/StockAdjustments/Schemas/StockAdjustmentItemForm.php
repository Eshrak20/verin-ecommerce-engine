<?php

namespace App\Filament\Resources\StockAdjustments\Schemas;

use App\Models\StockAdjustmentItem;
use App\Models\Variant;
use App\Services\StockService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class StockAdjustmentItemForm
{
    public static function schema(?int $stockEntryId = null, bool $isEditing = false): array
    {
        $selectedEntry = fn (Get $get): ?int => $stockEntryId ?? $get('../../stock_entry_id');

        return [
            Select::make('variant_id')
                ->label('Variant')
                ->options(fn (Get $get): array => Variant::withTrashed()
                    ->whereHas('stockEntryItems', fn (Builder $query) => $query
                        ->where('stock_entry_id', $selectedEntry($get)))
                    ->with(['historicalProduct', 'unit'])
                    ->get()
                    ->mapWithKeys(fn (Variant $variant): array => [
                        $variant->id => "{$variant->historicalProduct?->name} — {$variant->sku}"
                            .($variant->unit ? " ({$variant->unit->symbol})" : ''),
                    ])
                    ->all())
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->disabled(fn (Get $get): bool => ! $selectedEntry($get))
                ->rule(fn (Get $get) => Rule::exists('stock_entry_items', 'variant_id')
                    ->where('stock_entry_id', $selectedEntry($get)))
                ->afterStateUpdated(function (int|string|null $state, Set $set, ?Model $record): void {
                    $systemQuantity = self::systemQuantity($state, $record instanceof StockAdjustmentItem ? $record : null);

                    $set('system_quantity', $systemQuantity);
                    $set('adjustment_quantity', 0);
                    $set('actual_quantity', $systemQuantity);
                    $set('difference', 0);
                }),

            TextInput::make('system_quantity')
                ->numeric()
                ->disabled()
                ->default(0),

            Select::make('adjustment_type')
                ->label('Adjustment Type')
                ->options([
                    'increase' => 'Increase (+)',
                    'decrease' => 'Decrease (-)',
                ])
                ->required()
                ->live()
                ->afterStateUpdated(self::updatePreview(...)),

            TextInput::make('adjustment_quantity')
                ->numeric()
                ->minValue($isEditing ? 0 : 0.001)
                ->step(0.001)
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(self::updatePreview(...)),

            TextInput::make('actual_quantity')
                ->label('New Quantity')
                ->numeric()
                ->disabled()
                ->default(0),

            TextInput::make('difference')
                ->numeric()
                ->disabled()
                ->default(0),

            Textarea::make('reason')
                ->label('Item Adjustment Reason')
                ->rows(1),
        ];
    }

    public static function itemData(array $data, ?StockAdjustmentItem $item = null): array
    {
        $systemQuantity = self::systemQuantity($data['variant_id'], $item);

        $actualQuantity = self::actualQuantity(
            $systemQuantity,
            (float) $data['adjustment_quantity'],
            $data['adjustment_type'],
        );

        return [
            'variant_id' => $data['variant_id'],
            'system_quantity' => $systemQuantity,
            'actual_quantity' => $actualQuantity,
            'difference' => round($actualQuantity - $systemQuantity, 3),
            'reason' => $data['reason'] ?? null,
        ];
    }

    private static function systemQuantity(int|string|null $variantId, ?StockAdjustmentItem $item = null): float
    {
        if ($item && (int) $item->variant_id === (int) $variantId) {
            return (float) $item->system_quantity;
        }

        $variant = $variantId ? Variant::withTrashed()->find($variantId) : null;

        return $variant ? app(StockService::class)->getStock($variant) : 0;
    }

    private static function updatePreview(Get $get, Set $set): void
    {
        $systemQuantity = (float) $get('system_quantity');
        $actualQuantity = self::actualQuantity(
            $systemQuantity,
            (float) $get('adjustment_quantity'),
            $get('adjustment_type'),
        );

        $set('actual_quantity', $actualQuantity);
        $set('difference', round($actualQuantity - $systemQuantity, 3));
    }

    private static function actualQuantity(float $systemQuantity, float $adjustmentQuantity, ?string $type): float
    {
        $difference = match ($type) {
            'increase' => $adjustmentQuantity,
            'decrease' => -$adjustmentQuantity,
            default => 0,
        };

        return round(max(0, $systemQuantity + $difference), 3);
    }
}
