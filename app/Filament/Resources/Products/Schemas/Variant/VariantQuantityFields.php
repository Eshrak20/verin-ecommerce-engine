<?php

namespace App\Filament\Resources\Products\Schemas\Variant;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class VariantQuantityFields
{
    public static function schema(): array
    {
        return [
            self::unit(),

            self::minimumSaleQuantity(),

            self::saleQuantityIncrement(),
        ];
    }

    protected static function unit(): Select
    {
        return Select::make('unit_id')
            ->label('Unit')
            ->relationship('unit', 'name')
            ->searchable()
            ->preload()
            ->columnSpanFull();
    }

    protected static function minimumSaleQuantity(): TextInput
    {
        return TextInput::make('minimum_sale_quantity')
            ->label('Minimum Sale Quantity')
            ->numeric()
            ->minValue(0.001)
            ->default(1)
            ->required()
            ->columnSpan(1);
    }

    protected static function saleQuantityIncrement(): TextInput
    {
        return TextInput::make('sale_quantity_increment')
            ->label('Sale Quantity Increment')
            ->numeric()
            ->minValue(0.001)
            ->default(1)
            ->required()
            ->columnSpan(1);
    }
}