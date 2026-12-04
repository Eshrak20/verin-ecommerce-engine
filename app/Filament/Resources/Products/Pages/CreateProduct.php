<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Pages\BaseCreateRecord;

class CreateProduct extends BaseCreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl('edit', [
            'record' => $this->record,
        ]);
    }
}