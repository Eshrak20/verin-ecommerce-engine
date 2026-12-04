<?php

namespace App\Filament\Resources\Products\RelationManagers;

use App\Models\AttributeValue;
use App\Models\ProductColorGallery;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ColorGalleriesRelationManager extends RelationManager
{
    protected static string $relationship = 'colorGalleries';

    protected static ?string $title = 'Color Image Galleries';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('attribute_value_id')
                ->label('Color')
                ->required()
                ->searchable()
                ->options(fn () => AttributeValue::query()
                    ->with('attribute')
                    ->where('is_active', true)
                    ->whereHas('attribute', fn ($query) =>
                        $query->whereRaw('LOWER(name) = ?', ['color'])
                    )
                    ->get()
                    ->mapWithKeys(fn (AttributeValue $value) => [
                        $value->id => $value->value,
                    ])
                    ->all())
                ->disabled(fn (?ProductColorGallery $record) =>
                    $record !== null
                )
                ->unique(ignoreRecord: true),

            FileUpload::make('images')
                ->label('Color Images')
                ->multiple()
                ->image()
                ->reorderable()
                ->disk('public')
                ->directory(function (): string {
                    $product = $this->getOwnerRecord();

                    return 'Product/'
                        . Str::slug($product->slug ?: 'product')
                        . '/Colors';
                })
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('attributeValue.value')
                    ->label('Color')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('images')
                    ->label('Gallery')
                    ->disk('public')
                    ->stacked()
                    ->limit(5),

                TextColumn::make('variants_count')
                    ->label('Linked Variants')
                    ->counts('variants'),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, h:i A'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Color Gallery')
                    ->icon('heroicon-o-plus'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('id', 'desc');
    }
}
