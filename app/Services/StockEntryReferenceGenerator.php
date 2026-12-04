<?php

namespace App\Services;

use App\Models\StockEntry;

class StockEntryReferenceGenerator
{
    public function reference(): string
    {
        return $this->generate('REF');
    }

    public function challan(): string
    {
        return $this->generate('CHL');
    }

    private function generate(string $prefix): string
    {
        do {
            $number = random_int(1, 999999);

            $value = sprintf(
                '%s-%s-%06d',
                $prefix,
                now()->format('y'),
                $number
            );
        } while (
            StockEntry::query()
                ->where(function ($query) use ($value) {
                    $query
                        ->where('reference_no', $value)
                        ->orWhere('challan_no', $value);
                })
                ->exists()
        );

        return $value;
    }
}