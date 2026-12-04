<?php

namespace App\Services;

use App\Helpers\PricingHelper;
use App\Models\Variant;
use Illuminate\Validation\ValidationException;

class FlashSaleService
{
    public function __construct(
        protected PricingHelper $pricingHelper,
        protected StockService $stockService,
    ) {}

    public function getUnitCost(Variant $variant): ?float
    {
        return $this->pricingHelper->getUnitCost($variant);
    }

    public function getAvailableStock(Variant $variant): int
    {
        return (int) $this->stockService->getStock($variant);
    }

    /**
     * Validate a Flash Sale variant.
     */
    public function validateVariant(
        Variant $variant,
        float $flashSalePrice,
        ?int $quantityLimit = null
    ): void {
        $unitCost = $this->getUnitCost($variant);

        if ($unitCost === null) {
            throw ValidationException::withMessages([
                'sale_price' =>
                    "The variant {$variant->sku} has no valid unit cost from a posted stock entry. It cannot be added to a Flash Sale.",
            ]);
        }

        $regularSalePrice = (float) $variant->sale_price;

        if ($flashSalePrice <= $unitCost) {
            throw ValidationException::withMessages([
                'sale_price' =>
                    'Flash Sale Price must be greater than the Unit Cost of '
                    . $this->formatPrice($unitCost)
                    . '.',
            ]);
        }

        if ($flashSalePrice >= $regularSalePrice) {
            throw ValidationException::withMessages([
                'sale_price' =>
                    'Flash Sale Price must be lower than the Regular Sale Price of '
                    . $this->formatPrice($regularSalePrice)
                    . '.',
            ]);
        }

        if ($quantityLimit !== null) {
            $this->validateQuantity(
                $variant,
                $quantityLimit
            );
        }
    }

    /**
     * Validate Flash Sale quantity.
     */
    public function validateQuantity(
        Variant $variant,
        int $quantity
    ): void {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity_limit' =>
                    'Quantity Limit must be at least 1.',
            ]);
        }

        $stock = $this->getAvailableStock($variant);

        if ($quantity > $stock) {
            throw ValidationException::withMessages([
                'quantity_limit' =>
                    "Quantity Limit cannot exceed the available stock of {$stock}.",
            ]);
        }
    }

    /**
     * Get information needed by the Flash Sale form.
     */
    public function getVariantInformation(Variant $variant): array
    {
        return [
            'unit_cost' => $this->getUnitCost($variant),
            'regular_sale_price' => (float) $variant->sale_price,
            'available_stock' => $this->getAvailableStock($variant),
        ];
    }

    protected function formatPrice(float $price): string
    {
        return '৳' . number_format($price, 2);
    }
}