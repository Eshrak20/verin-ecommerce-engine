<?php

namespace App\Services;

use App\Helpers\PricingHelper;
use App\Models\Variant;
use Illuminate\Validation\ValidationException;

class VariantPricingService
{
    public function __construct(
        protected PricingHelper $pricingHelper
    ) {}

    /**
     * Validate the regular price of a variant.
     */
    public function validateRegularPrice(
        Variant $variant,
        float $price
    ): void {
        $unitCost = $this->pricingHelper->getUnitCost($variant);

        /*
         * No posted stock means there is no unit cost
         * to compare against.
         */
        if ($unitCost === null) {
            return;
        }

        if ($price <= $unitCost) {
            throw ValidationException::withMessages([
                'price' =>
                    'Regular Price must be greater than the stock Unit Price of '
                    . $this->pricingHelper->formatPrice($unitCost)
                    . '.',
            ]);
        }
    }

    /**
     * Validate the sale price of a variant.
     */
    public function validateSalePrice(
        Variant $variant,
        float $salePrice,
        float $regularPrice
    ): void {
        $unitCost = $this->pricingHelper->getUnitCost($variant);

        /*
         * Sale Price must always be lower than Regular Price.
         */
        if ($salePrice >= $regularPrice) {
            throw ValidationException::withMessages([
                'sale_price' =>
                    'Sale Price must be lower than the Regular Price of '
                    . $this->pricingHelper->formatPrice($regularPrice)
                    . '.',
            ]);
        }

        /*
         * If stock exists, Sale Price must be greater than Unit Cost.
         */
        if ($unitCost !== null && $salePrice <= $unitCost) {
            throw ValidationException::withMessages([
                'sale_price' =>
                    'Sale Price must be greater than the stock Unit Price of '
                    . $this->pricingHelper->formatPrice($unitCost)
                    . '.',
            ]);
        }
    }

    /**
     * Validate complete variant pricing.
     *
     * Business rule:
     *
     * Unit Cost < Sale Price < Regular Price
     */
    public function validatePricing(
        Variant $variant,
        float $price,
        ?float $salePrice = null
    ): void {
        $this->validateRegularPrice(
            $variant,
            $price
        );

        if ($salePrice !== null) {
            $this->validateSalePrice(
                $variant,
                $salePrice,
                $price
            );
        }
    }

    /**
     * Calculate sale price from a discount percentage.
     */
    public function calculateSalePrice(
        float $price,
        float $discount
    ): ?float {
        if ($price <= 0 || $discount <= 0) {
            return null;
        }

        $salePrice = $price - ($price * $discount / 100);

        return round($salePrice, 2);
    }
}