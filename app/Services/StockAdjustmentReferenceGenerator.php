<?php

namespace App\Services;

use App\Models\StockAdjustment;

class StockAdjustmentReferenceGenerator
{
    public function reference(): string
    {
        do {
            $number = random_int(1, 999999);

            $value = sprintf(
                'ADJ-%s-%06d',
                now()->format('y'),
                $number
            );
        } while (
            StockAdjustment::query()
                ->where('reference_no', $value)
                ->exists()
        );

        return $value;
    }
}