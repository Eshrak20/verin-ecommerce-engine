<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Resources\Products\Schemas\Variant\VariantAttributeField;
use App\Filament\Resources\Products\Schemas\Variant\VariantImageField;
use App\Filament\Resources\Products\Schemas\Variant\VariantPricingFields;
use App\Filament\Resources\Products\Schemas\Variant\VariantQuantityFields;
use App\Filament\Resources\Products\Schemas\Variant\VariantSkuField;
use App\Models\StockEntryItem;
use App\Models\Variant;
use App\Services\StockService;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Grid;

class VariantForm
{
    public static function schema(): array
    {
        return [

            Section::make('Variant Details')
                ->icon('heroicon-o-tag')
                ->columns(1)
                ->schema([
                    VariantAttributeField::make(),
                    VariantSkuField::make(),
                ]),

            Section::make('Inventory Overview')
                ->description('Track stock levels and purchase costs via stock entries.')
                ->icon('heroicon-o-cube')
                ->columns(2)
                ->schema([
                    Placeholder::make('buying_price')
                        ->label('Latest Buying Price')
                        ->content(function (?Variant $record): string {
                            if (! $record) {
                                return '—';
                            }

                            $cost = StockEntryItem::query()
                                ->where('variant_id', $record->id)
                                ->latest('id')
                                ->value('unit_cost');

                            return $cost !== null
                                ? '৳' . number_format((float) $cost, 2)
                                : 'No stock entry yet';
                        }),

                    Placeholder::make('current_stock')
                        ->label('Current Stock')
                        ->content(fn(?Variant $record): string => $record
                            ? (string) app(StockService::class)->getStock($record)
                            : '0'),

                    Placeholder::make('reserved_stock')
                        ->label('Reserved Stock')
                        ->content(fn(?Variant $record): string => $record
                            ? (string) app(StockService::class)->getReservedStock($record)
                            : '0'),

                    Placeholder::make('available_stock')
                        ->label('Available Stock')
                        ->content(fn(?Variant $record): string => $record
                            ? (string) app(StockService::class)->getAvailableStock($record)
                            : '0'),
                ]),

            Section::make('Pricing')
                ->icon('heroicon-o-banknotes')
                ->columns(2)
                ->schema(
                    VariantPricingFields::schema()
                ),

            Section::make('Sale & Inventory Settings')
                ->icon('heroicon-o-adjustments-horizontal')
                ->columns(2)
                ->schema(
                    VariantQuantityFields::schema()
                ),



            Section::make('Variant Images')
                ->icon('heroicon-o-photo')
                ->schema([
                    VariantImageField::make(),
                ]),
            Toggle::make('status')
                ->label('Active')
                ->default(true),
        ];
    }
}
