<?php

namespace App\Filament\Resources\FlashSales\Schemas\FlashSale;

class FlashSaleVariantFields
{
    public static function schema(): array
    {
        return [
            FlashSaleVariantSelect::make()
                ->columnSpanFull(),

            FlashSaleVariantInformation::make()
                ->columnSpanFull(),

            FlashSalePriceField::make(),

            FlashSaleQuantityField::make(),
        ];
    }
}