<?php

namespace App\Filament\Resources\Attributes\Schemas;

use App\Models\Unit;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AttributeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Attribute Name')
                    ->placeholder('e.g. RAM')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->inline(false)
                    ->default(true)
                    ->required(),

                Repeater::make('value_groups')
                    ->label('Value Groups')
                    ->schema([
                        TagsInput::make('values')
                            ->label('Values')
                            ->placeholder('Add values...')
                            ->helperText('Press Enter after each value.')
                            ->required(),

                        Select::make('unit_id')
                            ->label('Unit')
                            ->placeholder('No unit')
                            ->default(null)
                            ->options(
                                fn() => Unit::query()
                                    ->where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->pluck('name', 'id')
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ])
                    ->columns(2)
                    ->addActionLabel('Add Value Group')
                    ->defaultItems(1)
                    ->reorderable(false)
                    ->addable(true)
                    ->deletable(true)
                    ->required(),
            ]);
    }
}
