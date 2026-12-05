<?php

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Models\Variant;
use App\Services\StockService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(
        private readonly StockService $stockService,
    ) {}

    /**
     * Get or create the authenticated user's cart.
     */
    public function getCart(User $user): array
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
        ]);

        return $this->formatCart($this->loadCart($cart));
    }

    /**
     * Add a variant to the cart after checking available stock.
     */
    public function addItem(
        User $user,
        int $variantId,
        int $quantity = 1,
    ): array {
        $this->validateQuantity($quantity);

        return DB::transaction(function () use ($user, $variantId, $quantity) {
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
            ]);

            $cart = Cart::query()
                ->whereKey($cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            $variant = Variant::query()
                ->whereKey($variantId)
                ->where('status', true)
                ->whereHas('product', function ($query) {
                    $query->where('is_active', true);
                })
                ->lockForUpdate()
                ->first();

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'This product variant is unavailable.',
                ]);
            }

            $item = $cart->items()
                ->where('variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            $currentQuantity = (int) ($item?->quantity ?? 0);
            $requestedQuantity = $currentQuantity + $quantity;

            $availableStock = $this->stockService
                ->getAvailableStock($variant);

            if ($availableStock <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Sorry, this product is currently out of stock.',
                ]);
            }

            if ($requestedQuantity > $availableStock) {
                throw ValidationException::withMessages([
                    'quantity' => "You already have {$currentQuantity} units in your cart. "
                        .'You can add at most '
                        .max(0, $availableStock - $currentQuantity)
                        .' more units.',
                ]);
            }

            if ($item) {
                $item->quantity = $requestedQuantity;
                $item->save();
            } else {
                $cart->items()->create([
                    'variant_id' => $variant->id,
                    'quantity' => $quantity,
                ]);
            }

            return $this->formatCart($this->loadCart($cart));
        });
    }

    /**
     * Update a cart item's quantity after checking available stock.
     */
    public function updateItem(
        User $user,
        int $itemId,
        int $quantity,
    ): array {
        $this->validateQuantity($quantity);

        return DB::transaction(function () use ($user, $itemId, $quantity) {
            $cart = Cart::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw (new ModelNotFoundException)
                    ->setModel(CartItem::class, [$itemId]);
            }

            $item = $cart->items()
                ->whereKey($itemId)
                ->lockForUpdate()
                ->first();

            if (! $item) {
                throw (new ModelNotFoundException)
                    ->setModel(CartItem::class, [$itemId]);
            }

            $variant = Variant::query()
                ->whereKey($item->variant_id)
                ->where('status', true)
                ->whereHas('product', function ($query) {
                    $query->where('is_active', true);
                })
                ->lockForUpdate()
                ->first();

            if (! $variant) {
                throw ValidationException::withMessages([
                    'quantity' => 'This product variant is no longer available.',
                ]);
            }

            $this->validateAvailableStock($variant, $quantity);

            $item->quantity = $quantity;
            $item->save();

            return $this->formatCart($this->loadCart($cart));
        });
    }

    /**
     * Remove one item from the authenticated user's cart.
     */
    public function removeItem(User $user, int $itemId): array
    {
        return DB::transaction(function () use ($user, $itemId) {
            $cart = Cart::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw (new ModelNotFoundException)
                    ->setModel(CartItem::class, [$itemId]);
            }

            $item = $cart->items()
                ->whereKey($itemId)
                ->lockForUpdate()
                ->first();

            if (! $item) {
                throw (new ModelNotFoundException)
                    ->setModel(CartItem::class, [$itemId]);
            }

            $item->delete();

            return $this->formatCart($this->loadCart($cart));
        });
    }

    /**
     * Remove all items from the authenticated user's cart.
     */
    public function clearCart(User $user): array
    {
        return DB::transaction(function () use ($user) {
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
            ]);

            $cart = Cart::query()
                ->whereKey($cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cart->items()->delete();

            return $this->formatCart($this->loadCart($cart));
        });
    }

    /**
     * Validate the requested quantity against available stock.
     */
    private function validateAvailableStock(
        Variant $variant,
        int $requestedQuantity,
    ): void {
        $availableStock = $this->stockService
            ->getAvailableStock($variant);

        if ($availableStock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Sorry, this product is currently out of stock.',
            ]);
        }

        if ($requestedQuantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} units are currently available.",
            ]);
        }
    }

    /**
     * Reject zero or negative quantities.
     */
    private function validateQuantity(int $quantity): void
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be at least 1.',
            ]);
        }
    }

    /**
     * Load cart items and their related catalog data.
     */
    private function loadCart(Cart $cart): Cart
    {
        return $cart->load([
            'items' => fn ($query) => $query->whereHas('variant.product'),
            'items.variant.product.deliveryCharge',
            'items.variant.attributeValues.attribute',
        ]);
    }

    /**
     * Format cart data for the frontend.
     */
    private function formatCart(Cart $cart): array
    {
        // Keep delivery charges unique by product.
        $productsForDelivery = collect();

        $items = $cart->items->map(function (CartItem $item) use ($productsForDelivery) {
            $variant = $item->variant;
            $product = $variant->product;
            $deliveryCharge = $product?->deliveryCharge;

            $unitPrice = (float) ($variant->sale_price ?? $variant->price);
            $quantity = (int) $item->quantity;

            $insideDhakaCharge = (float) (
                $deliveryCharge?->inside_dhaka_charge ?? 0
            );

            $outsideDhakaCharge = (float) (
                $deliveryCharge?->outside_dhaka_charge ?? 0
            );

            // One delivery charge per unique product.
            if ($product) {
                $productsForDelivery->put($product->id, $product);
            }

            $variantName = $variant->attributeValues
                ->map(fn ($attributeValue) => $attributeValue->value)
                ->implode(', ');

            return [
                'id' => $item->id,
                'product_name' => $product?->name,
                'variant_name' => $variantName ?: null,
                'sku' => $variant->sku,
                'image' => $variant->toArray()['images'][0] ?? null,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'subtotal' => round($unitPrice * $quantity, 2),

                'delivery_charge' => [
                    'inside_dhaka' => $insideDhakaCharge,
                    'outside_dhaka' => $outsideDhakaCharge,
                ],
            ];
        });

        $subtotal = round($items->sum('subtotal'), 2);

        // Calculate delivery charges using unique products.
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

        return [
            'id' => $cart->id,
            'items' => $items->values()->all(),
            'items_count' => $items->count(),
            'total_quantity' => $items->sum('quantity'),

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
