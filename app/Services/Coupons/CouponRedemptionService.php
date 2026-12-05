<?php

namespace App\Services\Coupons;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class CouponRedemptionService
{
    public function reserve(Order $order, int $couponId, float $discount, bool $applyImmediately): void
    {
        $coupon = Coupon::query()->lockForUpdate()->find($couponId);

        if (! $coupon || ! $coupon->isCurrentlyUsable()) {
            throw ValidationException::withMessages([
                'coupon_code' => 'This coupon is no longer available.',
            ]);
        }

        $activeUsages = $coupon->usages()
            ->whereIn('status', ['reserved', 'applied']);

        if ($coupon->usage_limit !== null && $activeUsages->count() >= $coupon->usage_limit) {
            throw ValidationException::withMessages([
                'coupon_code' => 'This coupon has reached its usage limit.',
            ]);
        }

        if (
            $coupon->usage_limit_per_user !== null
            && (clone $activeUsages)->where('user_id', $order->user_id)->count() >= $coupon->usage_limit_per_user
        ) {
            throw ValidationException::withMessages([
                'coupon_code' => 'You have reached this coupon’s usage limit.',
            ]);
        }

        $usage = CouponUsage::query()->create([
            'coupon_id' => $couponId,
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'discount_amount' => round($discount, 2),
            'status' => $applyImmediately ? 'applied' : 'reserved',
            'redeemed_at' => $applyImmediately ? now() : null,
        ]);

        if ($applyImmediately) {
            $coupon->increment('usage_count');
        }
    }

    public function apply(Order $order): void
    {
        $usage = $order->couponUsages()->where('status', 'reserved')->lockForUpdate()->first();

        if (! $usage) {
            return;
        }

        $usage->update(['status' => 'applied', 'redeemed_at' => now()]);
        $usage->coupon()->increment('usage_count');
    }

    public function release(Order $order): void
    {
        $order->couponUsages()
            ->where('status', 'reserved')
            ->update(['status' => 'released']);
    }
}
