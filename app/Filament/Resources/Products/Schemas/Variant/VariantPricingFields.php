<?php

namespace App\Filament\Resources\Products\Schemas\Variant;

use App\Models\Variant;
use App\Services\VariantPricingService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\ValidationException;

class VariantPricingFields
{
    public static function schema(): array
    {
        return [
            self::regularPrice(),
            self::discount(),
            self::salePrice(),
            self::lowStockThreshold(),
        ];
    }

    protected static function regularPrice(): TextInput
    {
        return TextInput::make('price')
            ->label('Regular Price')
            ->numeric()
            ->prefix('৳')
            ->required()
            ->minValue(0)
            ->live(onBlur: true)
            ->afterStateUpdated(function (
                $state,
                Get $get,
                Set $set
            ): void {
                $discount = $get('discount');

                if ($state === null || $state === '' || $discount === null || $discount === '') {
                    return;
                }

                self::applyDiscount($get, $set);
            })
            ->rules([
                self::regularPriceRule(),
            ]);
    }

    protected static function discount(): TextInput
    {
        return TextInput::make('discount')
            ->label('Discount')
            ->numeric()
            ->suffix('%')
            ->minValue(0)
            ->maxValue(100)
            ->live(onBlur: true)
            ->afterStateUpdated(function (
                $state,
                Get $get,
                Set $set
            ): void {
                if ($state === null || $state === '') {
                    return;
                }

                self::applyDiscount($get, $set);
            })
            ->suffixAction(
                Action::make('applyDiscount')
                    ->label('Apply Discount')
                    ->icon('heroicon-o-check')
                    ->action(function (Get $get, Set $set): void {
                        self::applyDiscount($get, $set);
                    })
            );
    }

    protected static function salePrice(): TextInput
    {
        return TextInput::make('sale_price')
            ->label('Sale Price')
            ->numeric()
            ->prefix('৳')
            ->minValue(0)
            ->afterStateHydrated(function (
                Get $get,
                Set $set,
                $state
            ): void {
                $price = $get('price');

                // Don't overwrite the discount when no sale price exists.
                if (
                    $price === null ||
                    $price === '' ||
                    $state === null ||
                    $state === '' ||
                    (float) $price <= 0
                ) {
                    return;
                }

                $price = (float) $price;
                $salePrice = (float) $state;

                // Restore the previously saved discount percentage.
                $discount = (($price - $salePrice) / $price) * 100;

                $set(
                    'discount',
                    number_format(max(0, $discount), 2, '.', '')
                );
            })
            ->rules([
                self::salePriceRule(),
            ]);
    }

    protected static function lowStockThreshold(): TextInput
    {
        return TextInput::make('low_stock_threshold')
            ->label('Low Stock Alert')
            ->numeric()
            ->integer()
            ->minValue(0)
            ->default(5)
            ->required();
    }

    /**
     * Calculate and update the sale price from the regular price and discount.
     */
    protected static function applyDiscount(
        Get $get,
        Set $set
    ): void {
        $price = $get('price');
        $discount = $get('discount');

        if (
            $price === null ||
            $price === '' ||
            $discount === null ||
            $discount === ''
        ) {
            return;
        }

        $salePrice = app(VariantPricingService::class)
            ->calculateSalePrice(
                (float) $price,
                (float) $discount
            );

        if ($salePrice !== null) {
            $set(
                'sale_price',
                number_format($salePrice, 2, '.', '')
            );
        }
    }

    protected static function regularPriceRule(): \Closure
    {
        return function ($get) {
            return function (
                string $attribute,
                $value,
                \Closure $fail
            ) use ($get): void {
                $variant = self::getVariant($get);

                if (! $variant) {
                    return;
                }

                try {
                    app(VariantPricingService::class)
                        ->validateRegularPrice(
                            $variant,
                            (float) $value,
                        );
                } catch (ValidationException $exception) {
                    $message = $exception->errors()['price'][0] ?? null;

                    if ($message) {
                        $fail($message);
                    }
                }
            };
        };
    }

    protected static function salePriceRule(): \Closure
    {
        return function ($get) {
            return function (
                string $attribute,
                $value,
                \Closure $fail
            ) use ($get): void {
                // Skip validation when sale price is empty.
                if ($value === null || $value === '') {
                    return;
                }

                $salePrice = (float) $value;
                $regularPrice = (float) ($get('price') ?? 0);

                /*
             * Always validate sale price against regular price,
             * including when creating a new variant.
             */
                if ($salePrice >= $regularPrice) {
                    $fail(
                        'Sale Price must be lower than the Regular Price of '
                            . app(\App\Helpers\PricingHelper::class)
                            ->formatPrice($regularPrice)
                            . '.'
                    );

                    return;
                }

                /*
             * Validate against stock unit cost when the variant
             * already exists.
             */
                $variant = self::getVariant($get);

                if (! $variant) {
                    return;
                }

                try {
                    app(VariantPricingService::class)
                        ->validateSalePrice(
                            $variant,
                            $salePrice,
                            $regularPrice,
                        );
                } catch (ValidationException $exception) {
                    $message = $exception
                        ->errors()['sale_price'][0] ?? null;

                    if ($message) {
                        $fail($message);
                    }
                }
            };
        };
    }

    protected static function getVariant($get): ?Variant
    {
        $variantId = $get('id');

        if (! $variantId) {
            return null;
        }

        return Variant::find($variantId);
    }
}
