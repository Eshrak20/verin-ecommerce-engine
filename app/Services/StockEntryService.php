<?php

namespace App\Services;

use App\Models\StockEntry;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockEntryService
{
    public function post(StockEntry $stockEntry): void
    {
        DB::transaction(function () use ($stockEntry) {
            $stockEntry = StockEntry::query()
                ->lockForUpdate()
                ->with('items')
                ->findOrFail($stockEntry->id);

            if ($stockEntry->status !== 'draft') {
                return;
            }

            foreach ($stockEntry->items as $item) {
                StockMovement::create([
                    'variant_id' => $item->variant_id,
                    'type' => StockMovement::TYPE_IN,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->unit_cost,
                    'reference_type' => StockEntry::class,
                    'reference_id' => $stockEntry->id,
                    'notes' => "Stock entry {$stockEntry->reference_no}",
                    'created_by' => auth()->id(),
                ]);
            }

            $stockEntry->update([
                'status' => 'posted',
                'updated_by' => auth()->id(),
            ]);
        });
    }
}