<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Brand;
use App\Models\SubCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Details')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->live()
                                    ->required()
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('subcategory_id', null);
                                        $set('brand_id', null);
                                    }),

                                Select::make('subcategory_id')
                                    ->label('Subcategory')
                                    ->options(function (Get $get) {
                                        $categoryId = $get('category_id');

                                        if (! $categoryId) {
                                            return [];
                                        }

                                        return SubCategory::query()
                                            ->where('category_id', $categoryId)
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                            ->pluck('name', 'id');
                                    })
                                    ->searchable()
                                    ->native(false)
                                    ->live()
                                    ->disabled(fn(Get $get): bool => ! $get('category_id'))
                                    ->placeholder('Select a category first')
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('brand_id', null);
                                    }),

                                Select::make('brand_id')
                                    ->label('Brand')
                                    ->options(function (Get $get) {
                                        $subcategoryId = $get('subcategory_id');

                                        if (! $subcategoryId) {
                                            return [];
                                        }

                                        return Brand::query()
                                            ->where('sub_category_id', $subcategoryId)
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                            ->pluck('name', 'id');
                                    })
                                    ->searchable()
                                    ->native(false)
                                    ->disabled(fn(Get $get): bool => ! $get('subcategory_id'))
                                    ->placeholder('Select a subcategory first'),
                                Select::make('delivery_charge_id')
                                    ->label('Delivery Charge')
                                    ->relationship(
                                        name: 'deliveryCharge',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn($query) => $query
                                            ->where('is_active', true),
                                    )
                                    ->getOptionLabelFromRecordUsing(
                                        fn($record) => "{$record->name} — Inside: ৳{$record->inside_dhaka_charge} | Outside: ৳{$record->outside_dhaka_charge}"
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->helperText('Select the delivery rule for this product.')
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, $get, $set) {
                                        if (filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->suffixAction(
                                        Action::make('generateSlug')
                                            ->label('Regenerate Slug')
                                            ->icon('heroicon-o-arrow-path')
                                            ->action(function ($get, $set) {
                                                $name = $get('name');

                                                if (filled($name)) {
                                                    $set('slug', Str::slug($name));
                                                }
                                            })
                                    ),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured')
                                    ->default(false),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ]),

                        RichEditor::make('short_description')
                            ->label('Short Description')
                            ->toolbarButtons(['bold', 'italic', 'underline', 'strike', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'link', 'table', 'alignStart', 'alignCenter', 'alignEnd', 'alignJustify', 'codeBlock', 'undo', 'redo'])
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label('Description')
                            ->toolbarButtons(['bold', 'italic', 'underline', 'strike', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'link', 'table', 'alignStart', 'alignCenter', 'alignEnd', 'alignJustify', 'codeBlock', 'undo', 'redo'])
                            ->columnSpanFull(),


                    ]),

            ]);
    }
}
