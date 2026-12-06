<?php

namespace App\Filament\Resources\Products\RelationManagers;

use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Schemas\VariantForm;
use App\Models\AttributeValue;
use App\Models\Unit;
use App\Models\Variant;
use App\Services\Product\VariantCombinationGenerator;
use App\Services\StockService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $title = 'Product Variants';

    protected static ?string $recordTitleAttribute = 'sku';

    public function form(Schema $schema): Schema
    {
        return $schema->components(
            VariantForm::schema()
        );
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query
                    ->with([
                        'attributeValues.attribute',
                        'unit',
                    ])
                    ->withMax('stockEntryItems', 'id')
                    ->orderByDesc('id')
            )
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('medium'),

                TextColumn::make('attributeValues.value')
                    ->label('Attributes')
                    ->badge()
                    ->separator(',')
                    ->searchable(),
                TextColumn::make('buying_price')
                    ->label('Buying Price')
                    ->state(function (Variant $record): ?string {
                        $latestItem = $record->stockEntryItems()
                            ->latest('id')
                            ->first();

                        return $latestItem?->unit_cost;
                    })
                    ->money('BDT')
                    ->placeholder('—'),
                TextColumn::make('price')
                    ->label('Regular Price')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('sale_price')
                    ->label('Sale Price')
                    ->money('BDT')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('unit.name')
                    ->label('Unit')
                    ->placeholder('—'),
                TextColumn::make('current_stock')
                    ->label('Current Stock')
                    ->state(
                        fn (Variant $record): int => app(StockService::class)->getStock($record)
                    )
                    ->numeric()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('reserved_stock')
                    ->label('Reserved')
                    ->state(
                        fn (Variant $record): int => app(StockService::class)->getReservedStock($record)
                    )
                    ->numeric()
                    ->badge()
                    ->color('warning'),

                TextColumn::make('available_stock')
                    ->label('Available Stock')
                    ->state(
                        fn (Variant $record): int => app(StockService::class)->getAvailableStock($record)
                    )
                    ->numeric()
                    ->badge()
                    ->color(
                        fn ($state): string => (int) $state > 0 ? 'success' : 'danger'
                    ),

                TextColumn::make('catalog_status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Variant $record): string => match (true) {
                        $record->trashed() => 'Archived',
                        $record->status => 'Active',
                        default => 'Inactive',
                    })
                    ->color(fn (string $state): string => $state === 'Active' ? 'success' : 'gray'),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('productColorGallery.images')
                    ->label('Color Gallery')
                    ->stacked()
                    ->limit(3),
            ])

            ->headerActions([
                Action::make('generateVariants')
                    ->label('Generate Combinations')
                    ->icon('heroicon-o-squares-plus')
                    ->color('success')
                    ->modalHeading('Generate Product Variants')
                    ->modalDescription(
                        'Select values from multiple attributes. Every possible combination will be generated; existing combinations will be skipped.'
                    )
                    ->modalWidth('2xl')
                    ->schema([
                        Select::make('attribute_value_ids')
                            ->label('Attribute Values')
                            ->multiple()
                            ->searchable()
                            ->required()
                            ->options(fn () => AttributeValue::query()
                                ->with('attribute')
                                ->where('is_active', true)
                                ->orderBy('attribute_id')
                                ->orderBy('value')
                                ->get()
                                ->mapWithKeys(fn (AttributeValue $value) => [
                                    $value->id => $value->attribute->name
                                        .': '.$value->value,
                                ])
                                ->all())
                            ->helperText(
                                'Select all desired colors, sizes, or other attribute values.'
                            ),

                        TextInput::make('price')
                            ->label('Initial Regular Price')
                            ->numeric()
                            ->prefix('৳')
                            ->minValue(0)
                            ->required()
                            ->default(0),

                        Select::make('unit_id')
                            ->label('Unit')
                            ->options(fn () => Unit::query()
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->native(false),
                    ])
                    ->action(function (
                        array $data,
                        VariantsRelationManager $livewire,
                    ): void {
                        try {
                            $result = app(VariantCombinationGenerator::class)->generate(
                                $livewire->getOwnerRecord(),
                                $data['attribute_value_ids'],
                                (float) $data['price'],
                                isset($data['unit_id']) && $data['unit_id'] !== ''
                                    ? (int) $data['unit_id']
                                    : null,
                            );

                            Notification::make()
                                ->title('Variant generation completed')
                                ->body(
                                    "Created: {$result['created']}. "
                                        ."Skipped existing: {$result['skipped']}."
                                )
                                ->success()
                                ->send();
                        } catch (ValidationException $exception) {
                            Notification::make()
                                ->title('Could not generate variants')
                                ->body(collect($exception->errors())->flatten()->first())
                                ->danger()
                                ->send();
                        }
                    }),

                CreateAction::make()
                    ->label('Add Variant')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Create Product Variant')
                    ->modalWidth('5xl')
                    ->createAnother(false)
                    ->after(function (Variant $record): void {
                        $record->syncColorGallery();
                    }),

            ])

            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()->label('Archived variants')
                    ->trueLabel('Include archived variants')
                    ->falseLabel('Only archived variants'),
            ])
            ->recordUrl(fn (Variant $record): ?string => null)
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit Product Variant')
                    ->modalWidth('5xl')
                    ->visible(fn (Variant $record): bool => ! $record->trashed())
                    ->after(function (Variant $record): void {
                        $record->syncColorGallery();
                    }),

                DeleteAction::make()
                    ->label('Archive')
                    ->modalHeading('Archive Variant')
                    ->modalDescription('Remove this variant from the storefront and keep its history.')
                    ->modalSubmitActionLabel('Archive')
                    ->successNotificationTitle('Variant archived')
                    ->visible(fn (Variant $record): bool => ! $record->trashed())
                    ->authorize(fn (): bool => ProductResource::canDelete($this->getOwnerRecord())),

                RestoreAction::make()
                    ->visible(fn (Variant $record): bool => $record->trashed())
                    ->authorize(fn (): bool => ProductResource::canEdit($this->getOwnerRecord())),

                ForceDeleteAction::make()
                    ->label('Delete Permanently')
                    ->modalHeading('Permanently Delete Variant')
                    ->modalDescription('This permanently removes the variant. This action cannot be undone.')
                    ->authorize(fn (): bool => ProductResource::canDelete($this->getOwnerRecord()))
                    ->visible(fn (Variant $record): bool => ! $record->hasTransactionHistory()),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive Selected Variants')
                        ->modalHeading('Archive Selected Variants')
                        ->modalDescription('Remove the selected variants from the storefront and keep their history.')
                        ->modalSubmitActionLabel('Archive')
                        ->authorize(fn (): bool => ProductResource::canDelete($this->getOwnerRecord())),
                ]),
            ])
            ->defaultSort('id', 'desc')
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
