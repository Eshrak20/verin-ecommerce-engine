<?php

namespace App\Filament\Resources\DeliveryCharges\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryChargeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Delivery Charge Details')
                    ->description(
                        'Configure delivery charges for both locations.'
                    )
                    ->schema([
                        TextInput::make('name')
                            ->label('Delivery Rule Name')
                            ->placeholder('e.g. Standard Delivery')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),

                        TextInput::make('inside_dhaka_charge')
                            ->label('Inside Dhaka Charge')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->default(0)
                            ->prefix('৳'),

                        TextInput::make('outside_dhaka_charge')
                            ->label('Outside Dhaka Charge')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->default(0)
                            ->prefix('৳'),

                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('Optional delivery details')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}