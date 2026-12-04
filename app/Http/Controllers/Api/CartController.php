<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Cart\CartService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService,
    ) {}

    /**
     * Get the authenticated user's cart.
     */
    public function index(Request $request): JsonResponse
    {
        $cart = $this->cartService->getCart($request->user());

        return $this->response(
            true,
            'Cart retrieved successfully.',
            200,
            $cart
        );
    }

    /**
     * Add a variant to the cart.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'variant_id' => [
                'required',
                'integer',
                'exists:variants,id',
            ],
            'quantity' => [
                'sometimes',
                'integer',
                'min:1',
            ],
        ]);

        try {
            $cart = $this->cartService->addItem(
                $request->user(),
                (int) $validated['variant_id'],
                (int) ($validated['quantity'] ?? 1)
            );

            return $this->response(
                true,
                'Item added to cart successfully.',
                201,
                $cart
            );
        } catch (ValidationException $exception) {
            return $this->response(
                false,
                'Unable to add this item to the cart.',
                422,
                [
                    'errors' => $exception->errors(),
                ]
            );
        }
    }

    /**
     * Update a cart item's quantity.
     */
    public function update(Request $request, int $item): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        try {
            $cart = $this->cartService->updateItem(
                $request->user(),
                $item,
                (int) $validated['quantity']
            );

            return $this->response(
                true,
                'Cart item updated successfully.',
                200,
                $cart
            );
        } catch (ModelNotFoundException) {
            return $this->response(
                false,
                'Cart item not found.',
                404
            );
        } catch (ValidationException $exception) {
            return $this->response(
                false,
                'Unable to update this cart item.',
                422,
                [
                    'errors' => $exception->errors(),
                ]
            );
        }
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy(Request $request, int $item): JsonResponse
    {
        try {
            $cart = $this->cartService->removeItem(
                $request->user(),
                $item
            );

            return $this->response(
                true,
                'Item removed from cart successfully.',
                200,
                $cart
            );
        } catch (ModelNotFoundException) {
            return $this->response(
                false,
                'Cart item not found.',
                404
            );
        }
    }

    /**
     * Clear all items from the cart.
     */
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->cartService->clearCart($request->user());

        return $this->response(
            true,
            'Cart cleared successfully.',
            200,
            $cart
        );
    }
}