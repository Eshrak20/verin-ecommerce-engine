<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Coupons\CouponValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    public function validateCoupon(Request $request, CouponValidationService $service): JsonResponse
    {
        $user = $request->user();

        abort_unless($user, 401, 'Authentication required.');

        $key = 'coupon-validate:'.$user->getAuthIdentifier();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many coupon validation attempts. Please try again shortly.',
            ], 429, ['Retry-After' => RateLimiter::availableIn($key)]);
        }

        RateLimiter::hit($key, 60);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:64'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.variant_id' => ['required', 'integer', 'distinct', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        try {
            $quote = $service->validateForUser(
                $validated['code'],
                (int) $user->getAuthIdentifier(),
                $validated['items'],
            );
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully.',
            'data' => $quote,
        ]);
    }
}
