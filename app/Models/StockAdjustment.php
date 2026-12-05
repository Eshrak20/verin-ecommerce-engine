<?php

namespace App\Models;

use App\Enums\StockAdjustmentReason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class StockAdjustment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'stock_entry_id',
        'reference_no',
        'reason',
        'status',
        'notes',
        'created_by',
        'updated_by',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'reason' => StockAdjustmentReason::class,
            'approved_at' => 'datetime',
        ];
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function booted(): void
    {
        static::creating(function (StockAdjustment $adjustment): void {
            $userId = Auth::id();

            if ($userId !== null) {
                $adjustment->created_by ??= $userId;
                $adjustment->updated_by ??= $userId;
            }
        });

        static::updating(function (StockAdjustment $adjustment): void {
            $userId = Auth::id();

            if ($userId !== null) {
                $adjustment->updated_by = $userId;
            }
        });
    }
}
