<?php

namespace App\Filament\Resources\FlashSales\Schemas\FlashSale;

use App\Models\Variant;
use App\Services\StockService;
use Filament\Forms\Components\Select;

class FlashSaleVariantSelect
{
    public static function make(): Select
    {
        return Select::make('variant_id')
            ->label('Variant')
            ->options(
                fn () => self::getOptions()
            )
            ->searchable()
            ->preload()
            ->required()
            ->live()
            ->afterStateUpdated(function (callable $set): void {
                $set('sale_price', null);
                $set('quantity_limit', null);
            });
    }

    protected static function getOptions(): array
    {
        $stockService = app(StockService::class);

        return Variant::query()
            ->whereHas('product')
            ->with('product:id,name')
            ->where('status', true)
            ->get()
            ->mapWithKeys(function (Variant $variant) use ($stockService) {
                $stock = $stockService->getStock($variant);

                return [
                    $variant->id => sprintf(
                        '%s — %s | Stock: %d',
                        $variant->product->name,
                        $variant->sku,
                        $stock
                    ),
                ];
            })
            ->toArray();
    }
}
