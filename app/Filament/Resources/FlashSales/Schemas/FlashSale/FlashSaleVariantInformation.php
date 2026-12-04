<?php

namespace App\Filament\Resources\FlashSales\Schemas\FlashSale;

use App\Models\Variant;
use App\Services\FlashSaleService;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Utilities\Get;

class FlashSaleVariantInformation
{
    public static function make(): Placeholder
    {
        return Placeholder::make('variant_information')
            ->label('Current Variant Information')
            ->content(
                fn (Get $get): string =>
                    self::getContent($get)
            );
    }

    protected static function getContent(Get $get): string
    {
        $variantId = $get('variant_id');

        if (! $variantId) {
            return 'Select a variant to view its pricing and stock information.';
        }

        $variant = Variant::query()
            ->with('product:id,name')
            ->find($variantId);

        if (! $variant) {
            return 'Variant not found.';
        }

        $service = app(FlashSaleService::class);

        $information = $service->getVariantInformation($variant);

        $unitCost = $information['unit_cost'];
        $regularSalePrice = $information['regular_sale_price'];
        $stock = $information['available_stock'];

        if ($unitCost === null) {
            return '⚠️ No valid unit cost found from a posted stock entry. This variant cannot be used for a Flash Sale.';
        }

        return sprintf(
            'Unit Cost: ৳%s  •  Regular Sale Price: ৳%s  •  Available Stock: %d',
            number_format($unitCost, 2),
            number_format($regularSalePrice, 2),
            $stock
        );
    }
}