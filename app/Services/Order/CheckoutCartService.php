<?php

namespace App\Services\Order;

use App\Models\Cart;
use App\Models\Inventory;
use App\Models\Variant;
use Illuminate\Validation\ValidationException;

class CheckoutCartService
{
    /**
     * Prepare only selected cart items for checkout.
     */
    public function prepare(
        int $userId,
        array $cartItemIds,
    ): array {
        // Normalize IDs and reject duplicates.
        $cartItemIds = array_values(array_unique(
            array_map('intval', $cartItemIds)
        ));

        if (empty($cartItemIds) || in_array(0, $cartItemIds, true)) {
            throw ValidationException::withMessages([
                'cart_item_ids' => 'Please select at least one valid cart item.',
            ]);
        }

        // Lock the authenticated user's cart.
        $cart = Cart::query()
            ->where('user_id', $userId)
            ->lockForUpdate()
            ->first();

        if (! $cart) {
            throw ValidationException::withMessages([
                'cart_item_ids' => 'Your cart is empty or unavailable.',
            ]);
        }

        // Retrieve only the selected items belonging to this cart.
        $cartItems = $cart->items()
            ->whereIn('id', $cartItemIds)
            ->orderBy('variant_id')
            ->lockForUpdate()
            ->get();

        // Verify that every submitted ID belongs to this user's cart.
        if ($cartItems->count() !== count($cartItemIds)) {
            throw ValidationException::withMessages([
                'cart_item_ids' => 'One or more selected cart items are invalid or no longer available in your cart.',
            ]);
        }

        return [
            'cart' => $cart,
            ...$this->prepareItems($cartItems->map(fn ($item): array => [
                'cart_item_id' => $item->id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
            ])->all(), 'cart_item_ids'),
        ];
    }

    /**
     * @param  list<array{variant_id: int, quantity: int, cart_item_id?: int}>  $items
     */
    public function prepareGuest(array $items): array
    {
        return $this->prepareItems(
            collect($items)->sortBy('variant_id')->values()->all(),
            'items',
        );
    }

    private function prepareItems(array $items, string $errorField): array
    {
        $preparedItems = [];
        $productsForDelivery = collect();
        $subtotal = 0.0;

        foreach ($items as $item) {
            $quantity = round((float) $item['quantity'], 3);

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    $errorField => 'Every selected item must have a quantity of at least one.',
                ]);
            }

            // Lock the selected variant.
            $variant = Variant::query()
                ->with([
                    'product.deliveryCharge',
                    'attributeValues.attribute',
                ])
                ->whereKey($item['variant_id'])
                ->lockForUpdate()
                ->first();

            if (
                ! $variant
                || ! $variant->status
                || ! $variant->product
                || ! $variant->product->is_active
            ) {
                throw ValidationException::withMessages([
                    $errorField => 'A selected product variant is no longer available.',
                ]);
            }

            // Collect unique products for delivery charge calculation.
            $productsForDelivery->put(
                $variant->product_id,
                $variant->product,
            );

            // Lock and validate inventory.
            $inventory = Inventory::query()
                ->where('variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            if (! $inventory) {
                throw ValidationException::withMessages([
                    $errorField => "Stock information is missing for SKU {$variant->sku}.",
                ]);
            }

            if ((float) $inventory->available < $quantity) {
                throw ValidationException::withMessages([
                    $errorField => "Insufficient stock for SKU {$variant->sku}. Available quantity: {$inventory->available}.",
                ]);
            }

            // Always calculate the price from the database.
            $unitPrice = $variant->sale_price !== null
                ? (float) $variant->sale_price
                : (float) $variant->price;

            if ($unitPrice < 0) {
                throw ValidationException::withMessages([
                    $errorField => 'A selected product has an invalid price.',
                ]);
            }

            $lineTotal = round($unitPrice * $quantity, 2);

            $subtotal += $lineTotal;

            // Prepare variant attribute snapshots.
            $attributeValues = $variant->attributeValues
                ->map(fn ($attributeValue) => [
                    'attribute' => $attributeValue->attribute?->name,
                    'value' => $attributeValue->value,
                ])
                ->values()
                ->all();

            $variantName = collect($attributeValues)
                ->map(fn (array $attribute) => trim(
                    ($attribute['attribute'] ?? '')
                    .': '
                    .($attribute['value'] ?? '')
                ))
                ->filter(fn (string $value) => $value !== ':')
                ->implode(', ');

            $preparedItems[] = [
                'cart_item_id' => $item['cart_item_id'] ?? null,
                'variant' => $variant,
                'inventory' => $inventory,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'attribute_values' => $attributeValues,
                'variant_name' => $variantName !== ''
                    ? $variantName
                    : null,
            ];
        }

        // Calculate delivery charges for unique products.
        $insideDhakaDeliveryCharge = round(
            $productsForDelivery->sum(
                fn ($product) => (float) (
                    $product->deliveryCharge?->inside_dhaka_charge ?? 0
                )
            ),
            2
        );

        $outsideDhakaDeliveryCharge = round(
            $productsForDelivery->sum(
                fn ($product) => (float) (
                    $product->deliveryCharge?->outside_dhaka_charge ?? 0
                )
            ),
            2
        );

        $subtotal = round($subtotal, 2);

        return [
            'items' => $preparedItems,
            'products' => $productsForDelivery,

            'subtotal' => $subtotal,

            'delivery_charge' => [
                'inside_dhaka' => $insideDhakaDeliveryCharge,
                'outside_dhaka' => $outsideDhakaDeliveryCharge,
            ],

            'total_inside_dhaka' => round(
                $subtotal + $insideDhakaDeliveryCharge,
                2
            ),

            'total_outside_dhaka' => round(
                $subtotal + $outsideDhakaDeliveryCharge,
                2
            ),
        ];
    }
}
