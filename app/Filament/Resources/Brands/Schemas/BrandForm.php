<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\SubCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->live()
                    ->required()
                    ->afterStateUpdated(function (Set $set) {
                        $set('sub_category_id', null);
                    })
                    ->columnSpanFull(),

                Select::make('sub_category_id')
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
                    ->required()
                    ->disabled(fn (Get $get): bool => ! $get('category_id'))
                    ->placeholder('Select a category first')
                    ->helperText('Only subcategories belonging to the selected category are shown.')
                    ->rules([
                        fn (Get $get) => Rule::exists('sub_categories', 'id')
                            ->where('category_id', $get('category_id')),
                    ])
                    ->columnSpanFull(),

                TextInput::make('name')
                    ->label('Brand Name')
                    ->placeholder('e.g. Samsung')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, Set $set) {
                        $set('slug', Str::slug($state));
                    }),

                TextInput::make('slug')
                    ->label('Slug')
                    ->placeholder('samsung')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                FileUpload::make('logo')
                    ->label('Brand Logo')
                    ->image()
                    ->disk('public')
                    ->directory('brands')
                    ->imageEditor()
                    ->imagePreviewHeight('200')
                    ->maxSize(2048),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->inline(false),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->minValue(0)
                    ->required(),
            ]);
    }
}