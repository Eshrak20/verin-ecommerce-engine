<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Pages\BaseEditRecord;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;

class EditProduct extends BaseEditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Archive')
                ->modalHeading('Archive Product')
                ->modalDescription('Remove this product from the storefront and keep its history.')
                ->modalSubmitActionLabel('Archive')
                ->successNotificationTitle('Product archived')
                ->authorize(fn (Product $record): bool => ProductResource::canDelete($record)),

            RestoreAction::make()
                ->authorize(fn (Product $record): bool => ProductResource::canEdit($record)),

            ForceDeleteAction::make()
                ->label('Delete Permanently')
                ->modalHeading('Permanently Delete Product')
                ->modalDescription('All product media will be deleted from Cloudinary before the product and its variants are permanently removed. This may take a few seconds and cannot be undone.')
                ->authorize(fn (Product $record): bool => ProductResource::canDelete($record))
                ->visible(fn (Product $record): bool => ! $record->hasTransactionHistory()),
        ];
    }
}
