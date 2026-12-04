<?php

namespace App\Filament\Resources\FlashSales\Pages;

use App\Filament\Resources\FlashSales\FlashSaleResource;
use App\Filament\Resources\Pages\BaseEditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFlashSale extends BaseEditRecord
{
    protected static string $resource = FlashSaleResource::class;

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        // Variants are managed by FlashSaleVariantsRelationManager.
        // Do not sync an absent sale_variants field, because sync([])
        // would detach every variant from this flash sale.
        unset($data['sale_variants']);

        $record->update($data);

        return $record;
    }
}
