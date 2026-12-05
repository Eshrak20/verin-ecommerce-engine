<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\StockAdjustment;
use App\Models\StockEntryItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\Notification\PushNotificationService;
use App\Support\Rbac\AuthorizesPermissions;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockAdjustmentApprovalService
{
    public function approve(StockAdjustment $adjustment): void
    {
        $user = auth()->user();

        // Check the existing custom RBAC permission.
        if (
            ! $user instanceof User
            || ! AuthorizesPermissions::check(
                $user,
                'stock_adjustments.approve'
            )
        ) {
            throw new AuthorizationException(
                'You do not have permission to approve stock adjustments.'
            );
        }

        DB::transaction(function () use ($adjustment, $user): void {

            // Prevent concurrent approval of the same adjustment.
            $adjustment = StockAdjustment::query()
                ->lockForUpdate()
                ->findOrFail($adjustment->id);

            if ($adjustment->status !== 'pending') {
                throw new RuntimeException(
                    'Only pending stock adjustments can be approved.'
                );
            }

            $adjustment->load('items');

            foreach ($adjustment->items as $item) {
                $belongsToStockEntry = StockEntryItem::query()
                    ->where(
                        'stock_entry_id',
                        $adjustment->stock_entry_id
                    )
                    ->where('variant_id', $item->variant_id)
                    ->exists();

                if (! $belongsToStockEntry) {
                    throw new RuntimeException(
                        "Variant {$item->variant_id} does not belong to the selected stock entry."
                    );
                }

                $difference = (float) $item->difference;

                if ($difference == 0.0) {
                    continue;
                }

                $inventory = Inventory::query()
                    ->where('variant_id', $item->variant_id)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory) {
                    $actualQuantity = (float) $item->actual_quantity;

                    if ($actualQuantity < 0) {
                        throw new RuntimeException(
                            'Actual stock quantity cannot be negative.'
                        );
                    }

                    $inventory = Inventory::create([
                        'variant_id' => $item->variant_id,
                        'on_hand' => $actualQuantity,
                        'reserved' => 0,
                    ]);
                } else {
                    $newQuantity =
                        (float) $inventory->on_hand + $difference;

                    if ($newQuantity < 0) {
                        throw new RuntimeException(
                            "Stock adjustment would make inventory negative for variant {$item->variant_id}."
                        );
                    }

                    $inventory->update([
                        'on_hand' => $newQuantity,
                    ]);
                }

                StockMovement::create([
                    'variant_id' => $item->variant_id,

                    'type' => $difference > 0
                        ? StockMovement::TYPE_ADJUSTMENT_IN
                        : StockMovement::TYPE_ADJUSTMENT_OUT,

                    'quantity' => abs($difference),
                    'unit_cost' => null,

                    'reference_type' => StockAdjustment::class,
                    'reference_id' => $adjustment->id,

                    'notes' => "Stock adjustment {$adjustment->reference_no}",

                    'created_by' => $user->id,
                ]);
            }

            // Preserve the last editor when approval happens.
            $lastEditorId = $adjustment->updated_by;

            // Update approval fields without firing model events.
            $adjustment->status = 'approved';
            $adjustment->approved_by = $user->id;
            $adjustment->approved_at = now();

            $adjustment->saveQuietly();

            // Restore the original editor ID in memory.
            $adjustment->updated_by = $lastEditorId;
        });

        $adjustment->load('items.variant.product');
        $notifications = app(PushNotificationService::class);
        $notifications->checkLowStock($adjustment->items->pluck('variant'));
        $notifications->stockAdjustmentApproved($adjustment->fresh());
    }
}
