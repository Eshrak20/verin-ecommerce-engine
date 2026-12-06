<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class ProductsTable
{
    /**
     * Format timestamps consistently.
     */
    private static function formatDateTime(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Carbon::parse($value)->format('d M Y, h:i A');
    }

    /**
     * Configure the products table.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Product Name')
                    ->searchable()
                    ->sortable()
                    ->limit(35)
                    ->tooltip(fn (Product $record): string => $record->name),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable()
                    ->limit(35)
                    ->tooltip(fn (Product $record): string => $record->slug)
                    ->copyable()
                    ->copyMessage('Product slug copied')
                    ->copyMessageDuration(1500),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                TextColumn::make('catalog_status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Product $record): string => match (true) {
                        $record->trashed() => 'Archived',
                        $record->is_active => 'Active',
                        default => 'Inactive',
                    })
                    ->color(fn (string $state): string => $state === 'Active' ? 'success' : 'gray'),

            ])
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()->label('Archived products')
                    ->trueLabel('Include archived products')
                    ->falseLabel('Only archived products'),
            ])
            ->recordUrl(
                fn (Product $record): ?string => $record->trashed()
                    ? null
                    : ProductResource::getUrl('edit', ['record' => $record])
            )
            ->recordActions([
                EditAction::make()
                    ->visible(fn (Product $record): bool => ! $record->trashed()),
                RestoreAction::make()
                    ->label('Restore')
                    ->visible(fn (Product $record): bool => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive Selected Products')
                        ->modalHeading('Archive Selected Products')
                        ->modalDescription('Remove the selected products from the storefront and keep their history.')
                        ->modalSubmitActionLabel('Archive')
                        ->authorize(fn (): bool => ProductResource::canDeleteAny()),
                ]),
            ]);
    }
}
