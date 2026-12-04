<?php

namespace App\Filament\Resources\FlashSales\Pages;

use App\Filament\Resources\FlashSales\FlashSaleResource;
use App\Filament\Resources\Pages\BaseCreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateFlashSale extends BaseCreateRecord
{
    protected static string $resource = FlashSaleResource::class;

    protected array $saleVariants = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->saleVariants = $this->normalizeSaleVariants(
            $data['sale_variants'] ?? []
        );

        unset($data['sale_variants']);

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            $flashSale = static::getModel()::create($data);

            $flashSale->variants()->sync(
                $this->saleVariants
            );

            return $flashSale;
        });
    }

    private function normalizeSaleVariants(array $data): array
    {
        $variants = [];

        $walk = function (array $items) use (&$walk, &$variants): void {

            foreach ($items as $item) {

                if (
                    is_array($item) &&
                    array_key_exists('variant_id', $item)
                ) {
                    if (empty($item['variant_id'])) {
                        continue;
                    }

                    $variants[$item['variant_id']] = [
                        'sale_price' => $item['sale_price'],
                        'quantity_limit' => $item['quantity_limit'] ?? null,
                        'sold_quantity' => 0,
                    ];

                    continue;
                }

                if (is_array($item)) {
                    $walk($item);
                }
            }
        };

        $walk($data);

        return $variants;
    }
}