<?php

namespace App\Filament\Resources\Footers\Schemas;

use App\Models\FooterCategory;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FooterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('footer_category_id')
                    ->label('Category')
                    ->relationship(
                        name: 'category',
                        titleAttribute: 'name'
                    )
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Category Name')
                            ->required()
                            ->maxLength(255)
                            ->unique(table: 'footer_categories', column: 'name'),
                    ])
                    ->createOptionUsing(function (array $data): int {
                        $category = FooterCategory::query()->firstOrCreate(
                            ['slug' => Str::slug($data['name'])],
                            ['name' => $data['name']]
                        );

                        return $category->getKey();
                    })
                    ->required(),

                Grid::make(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set): void {
                                $set('slug', Str::slug($state ?? ''));
                            }),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(table: 'footer_subcategories', column: 'slug', ignoreRecord: true),
                    ]),

                RichEditor::make('description')
                    ->label('Description')
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}
