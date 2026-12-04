<?php

namespace App\Enums;

enum StockAdjustmentReason: string
{
    case PHYSICAL_COUNT = 'physical_count';
    case DAMAGE = 'damage';
    case LOST = 'lost';
    case FOUND = 'found';
    case RETURN = 'return';
    case PURCHASE = 'purchase';
    case SALE = 'sale';
    case TRANSFER = 'transfer';
    case SYSTEM_ERROR = 'system_error';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::PHYSICAL_COUNT => 'Physical Count',
            self::DAMAGE => 'Damage',
            self::LOST => 'Lost',
            self::FOUND => 'Found',
            self::RETURN => 'Return',
            self::PURCHASE => 'Purchase',
            self::SALE => 'Sale',
            self::TRANSFER => 'Transfer',
            self::SYSTEM_ERROR => 'System Error',
            self::OTHER => 'Other',
        };
    }
}