<?php

namespace App\Filament\Resources\Products\Schemas\Variant;

use App\Filament\Forms\CloudinaryFileUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Str;

class VariantImageField
{
    public static function make(): FileUpload
    {
        return CloudinaryFileUpload::make('images')
            ->label('Variant Images')
            ->multiple()
            ->image()
            ->directory(function ($livewire, Get $get): string {
                $product = $livewire->getOwnerRecord();

                $productFolder = Str::slug(
                    $product->slug ?: 'unknown-product'
                );

                $variantFolder = Str::slug(
                    $get('sku') ?: 'unknown-variant'
                );

                return "Product/{$productFolder}/{$variantFolder}";
            })
            ->reorderable()
            ->appendFiles()
            ->columnSpanFull();
    }
}
