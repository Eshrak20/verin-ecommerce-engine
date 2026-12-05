<?php

namespace App\Filament\Resources\Products\Schemas\Variant;

use App\Services\SkuGeneratorService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class VariantSkuField
{
    public static function make(): TextInput
    {
        return TextInput::make('sku')
            ->label('SKU')
            ->readOnly()
            ->required()
            ->unique(ignoreRecord: true)
            ->maxLength(255)
            ->suffixAction(
                Action::make('generateSku')
                    ->label('Generate SKU')
                    ->icon('heroicon-o-sparkles')
                    ->action(function (
                        Get $get,
                        Set $set,
                        $livewire,
                    ): void {
                        $product = $livewire->getOwnerRecord();

                        $variantIndex = $product->variants()
                            ->withTrashed()
                            ->count() + 1;

                        $sku = app(SkuGeneratorService::class)
                            ->generate(
                                (int) $product->id,
                                $product->subcategory_id
                                    ? (int) $product->subcategory_id
                                    : null,
                                $product->brand_id
                                    ? (int) $product->brand_id
                                    : null,
                                array_map(
                                    'intval',
                                    $get('attributeValues') ?? [],
                                ),
                                $variantIndex,
                            );

                        $set('sku', $sku);
                    })
            );
    }
}
