<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\StockEntry;
use App\Models\StockMovement;
use App\Services\Notification\PushNotificationService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockEntryPostingService
{
    public function post(StockEntry $stockEntry): void
    {
        DB::transaction(function () use ($stockEntry) {

            if ($stockEntry->status !== 'draft') {
                throw new RuntimeException(
                    'Only draft stock entries can be posted.'
                );
            }

            $stockEntry->load('items');

            foreach ($stockEntry->items as $item) {

                /*
                 * 1. Create or update inventory
                 */
                $inventory = Inventory::firstOrCreate(
                    [
                        'variant_id' => $item->variant_id,
                    ],
                    [
                        'on_hand' => 0,
                        'reserved' => 0,
                    ]
                );

                $inventory->increment(
                    'on_hand',
                    $item->quantity
                );

                /*
                 * 2. Create stock movement
                 */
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

            /*
             * 3. Mark stock entry as posted
             */
            $stockEntry->update([
                'status' => 'posted',
                'updated_by' => auth()->id(),
            ]);
        });

        app(PushNotificationService::class)->stockPosted($stockEntry->fresh());
    }
}
