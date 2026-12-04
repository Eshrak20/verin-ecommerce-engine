<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Unit Name')
                    ->placeholder('e.g. Gigabyte')
                    ->required(),

                TextInput::make('code')
                    ->label('Unit Code')
                    ->placeholder('e.g. GB')
                    ->maxLength(20)
                    ->required(),

                TextInput::make('symbol')
                    ->label('Symbol')
                    ->placeholder('e.g. GB')
                    ->maxLength(10)
                    ->required(),

                TextInput::make('unit_type')
                    ->label('Unit Type')
                    ->placeholder('e.g. Digital Storage, Weight, Volume')
                    ->datalist(
                        fn() => \App\Models\Unit::query()
                            ->whereNotNull('unit_type')
                            ->where('unit_type', '!=', '')
                            ->distinct()
                            ->orderBy('unit_type')
                            ->pluck('unit_type')
                            ->toArray()
                    )
                    ->required()
                    ->maxLength(100),

                Select::make('base_unit_id')
                    ->label('Base Unit')
                    ->relationship(
                        name: 'baseUnit',
                        titleAttribute: 'name',
                    )
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->placeholder('Select a base unit')
                    ->helperText('Select the base unit used for conversion.'),

                TextInput::make('conversion_factor')
                    ->label('Conversion Factor')
                    ->placeholder('e.g. 1000000000')
                    ->helperText('How many base units equal 1 of this unit.')
                    ->numeric()
                    ->default(1.0)
                    ->required(),

                Toggle::make('allow_decimal')
                    ->label('Allow Decimal')
                    ->helperText('Allow values such as 1.5 or 2.75.')
                    ->default(false)
                    ->required(),

                TextInput::make('decimal_places')
                    ->label('Decimal Places')
                    ->placeholder('e.g. 2')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->required(),

                Toggle::make('is_default')
                    ->label('Default Unit')
                    ->helperText('Use this as the default unit for this unit type.')
                    ->default(false)
                    ->required(),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->placeholder('e.g. 1')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),
            ]);
    }
}
