<?php

namespace App\Services\Coupons;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\ProductVariant;
use App\Models\Variant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CouponValidationService
{
    public function __construct(
        private readonly StockCostResolver $costResolver,
    ) {}

    /**
     * $items: [['variant_id' => int, 'quantity' => int], ...]
     * Prices always come from the database, never from the client.
     */
    public function validateForUser(string $code, int $userId, array $items): array
    {
        $coupon = Coupon::query()
            ->whereRaw('UPPER(code) = ?', [mb_strtoupper(trim($code))])
            ->first();

        if (! $coupon || ! $coupon->isCurrentlyUsable()) {
            throw ValidationException::withMessages(['code' => 'This coupon is invalid, inactive, or expired.']);
        }

        $successfulOrReservedUsageQuery = CouponUsage::query()
            ->where('coupon_id', $coupon->id)
            ->whereIn('status', ['reserved', 'applied']);

        if ($coupon->usage_limit !== null && (clone $successfulOrReservedUsageQuery)->count() >= $coupon->usage_limit) {
            throw ValidationException::withMessages(['code' => 'This coupon has reached its usage limit.']);
        }

        $userUsageCount = (clone $successfulOrReservedUsageQuery)
            ->where('user_id', $userId)
            ->count();

        if ($coupon->usage_limit_per_user !== null && $userUsageCount >= $coupon->usage_limit_per_user) {
            throw ValidationException::withMessages(['code' => 'You have already used this coupon the maximum allowed number of times.']);
        }

        $quantities = collect($items)->keyBy('variant_id');
        $variantIds = $quantities->keys()->map(fn ($id) => (int) $id)->all();

        /** @var Collection<int, ProductVariant> $variants */
        $variants = Variant::query()
            ->with('product')
            ->whereIn('id', $variantIds)
            ->where('status', true)
            ->get()
            ->keyBy('id');

        if ($variants->count() !== count(array_unique($variantIds))) {
            throw ValidationException::withMessages(['items' => 'One or more selected products are unavailable.']);
        }

        $eligibleProductIds = $coupon->scope === 'product'
            ? $coupon->products()->pluck('products.id')->map(fn ($id) => (int) $id)->all()
            : null;

        if ($coupon->scope === 'product' && empty($eligibleProductIds)) {
            throw ValidationException::withMessages(['code' => 'This coupon has no eligible products configured.']);
        }

        $lines = [];
        $subtotal = 0.0;
        $eligibleSubtotal = 0.0;

        foreach ($quantities as $variantId => $item) {
            $variant = $variants->get((int) $variantId);
            $quantity = (int) $item['quantity'];

            $price = $variant->sale_price !== null && (float) $variant->sale_price > 0
                ? (float) $variant->sale_price
                : (float) $variant->price;

            $lineSubtotal = round($price * $quantity, 2);
            $eligible = $coupon->scope === 'order'
                || in_array((int) $variant->product_id, $eligibleProductIds, true);

            $lines[] = [
                'variant_id' => (int) $variantId,
                'product_id' => (int) $variant->product_id,
                'quantity' => $quantity,
                'unit_price' => round($price, 2),
                'line_subtotal' => $lineSubtotal,
                'eligible' => $eligible,
            ];

            $subtotal += $lineSubtotal;
            if ($eligible) {
                $eligibleSubtotal += $lineSubtotal;
            }
        }

        $subtotal = round($subtotal, 2);
        $eligibleSubtotal = round($eligibleSubtotal, 2);

        if ($eligibleSubtotal <= 0) {
            throw ValidationException::withMessages(['code' => 'Your cart has no eligible items for this coupon.']);
        }

        if ($eligibleSubtotal < (float) $coupon->min_order_amount) {
            throw ValidationException::withMessages([
                'code' => 'The eligible subtotal does not meet the minimum purchase amount.',
            ]);
        }

        $discount = $coupon->discount_type === 'percentage'
            ? $eligibleSubtotal * ((float) $coupon->discount_value / 100)
            : (float) $coupon->discount_value;

        if ($coupon->max_discount_amount !== null) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }

        $discount = round(min($discount, $eligibleSubtotal), 2);
        $allocations = $this->allocateDiscount($lines, $discount);

        $belowCostLines = [];
        foreach ($lines as $line) {
            if (! $line['eligible']) {
                continue;
            }

            $allocated = $allocations[$line['variant_id']] ?? 0.0;
            $effectiveUnitPrice = ($line['line_subtotal'] - $allocated) / $line['quantity'];
            $cost = $this->costResolver->forVariant($line['variant_id']);

            // No cost record means the system cannot prove the discount is safe.
            if ($cost === null || $effectiveUnitPrice < $cost) {
                $belowCostLines[] = [
                    'variant_id' => $line['variant_id'],
                    'cost_known' => $cost !== null,
                    'unit_cost' => $cost,
                    'effective_unit_price' => round($effectiveUnitPrice, 2),
                ];
            }
        }

        if ($belowCostLines !== []) {
            $authorized = $coupon->requires_below_cost_approval
                && $coupon->approved_by !== null
                && $coupon->approved_at !== null
                && filled($coupon->approval_reason);

            if (! $authorized) {
                throw ValidationException::withMessages([
                    'code' => 'This coupon requires authorized below-cost approval before it can be used.',
                ]);
            }

            // Approval permits this campaign to run below cost. Missing cost still gets surfaced for audit.
        }

        return [
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'scope' => $coupon->scope,
                'discount_type' => $coupon->discount_type,
                'discount_value' => (float) $coupon->discount_value,
            ],
            'subtotal' => $subtotal,
            'eligible_subtotal' => $eligibleSubtotal,
            'coupon_discount' => $discount,
            'total_before_shipping' => round($subtotal - $discount, 2),
            'lines' => array_map(function (array $line) use ($allocations): array {
                $line['coupon_discount'] = $allocations[$line['variant_id']] ?? 0.0;
                $line['line_total_after_coupon'] = round($line['line_subtotal'] - $line['coupon_discount'], 2);
                unset($line['eligible']);
                return $line;
            }, $lines),
            'below_cost_lines' => $belowCostLines,
            'currency' => 'BDT',
        ];
    }

    private function allocateDiscount(array $lines, float $discount): array
    {
        $eligibleLines = array_values(array_filter($lines, fn (array $line) => $line['eligible']));
        $eligibleSubtotal = array_sum(array_column($eligibleLines, 'line_subtotal'));
        $allocations = [];
        $remaining = $discount;

        foreach ($eligibleLines as $index => $line) {
            if ($index === count($eligibleLines) - 1) {
                $allocation = round($remaining, 2);
            } else {
                $allocation = $eligibleSubtotal > 0
                    ? round($discount * ($line['line_subtotal'] / $eligibleSubtotal), 2)
                    : 0.0;
                $allocation = min($allocation, $line['line_subtotal'], $remaining);
            }

            $allocations[$line['variant_id']] = $allocation;
            $remaining = round($remaining - $allocation, 2);
        }

        return $allocations;
    }
}
