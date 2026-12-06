<?php

namespace App\Filament\Resources\Coupons\Tables;

use App\Filament\Filters\DateRangeFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class CouponsFilters
{
    public static function make(): array
    {
        return [
            DateRangeFilter::make(),

            SelectFilter::make('scope')
                ->label('Coupon Scope')
                ->options([
                    'order' => 'Entire Order',
                    'product' => 'Selected Products',
                ]),

            SelectFilter::make('discount_type')
                ->label('Discount Type')
                ->options([
                    'fixed' => 'Fixed Amount',
                    'percentage' => 'Percentage',
                ]),

            TernaryFilter::make('is_active')
                ->label('Coupon Status')
                ->placeholder('All Coupons')
                ->trueLabel('Active')
                ->falseLabel('Inactive'),

            TernaryFilter::make('requires_below_cost_approval')
                ->label('Below-Cost Approval')
                ->placeholder('All Coupons')
                ->trueLabel('Approval Required')
                ->falseLabel('Approval Not Required'),
        ];
    }
}
