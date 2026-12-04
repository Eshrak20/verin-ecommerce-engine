<?php

namespace App\Filament\Resources\FlashSales\Schemas\FlashSale;

use App\Models\Variant;
use App\Services\FlashSaleService;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\ValidationException;

class FlashSaleQuantityField
{
    public static function make(): TextInput
    {
        return TextInput::make('quantity_limit')
            ->label('Quantity Limit')
            ->numeric()
            ->integer()
            ->minValue(1)
            ->nullable()
            ->helperText(
                fn(Get $get): string =>
                self::getHelperText($get)
            )
            ->rules([
                self::validationRule(),
            ]);
    }

    protected static function getHelperText(Get $get): string
    {
        $variant = self::getVariant($get);

        if (! $variant) {
            return 'Select a variant first.';
        }

        $stock = app(FlashSaleService::class)
            ->getAvailableStock($variant);

        return "Maximum available quantity: {$stock}";
    }

    protected static function validationRule(): \Closure
    {
        return function (Get $get) {
            return function (
                string $attribute,
                mixed $value,
                \Closure $fail
            ) use ($get): void {
                if ($value === null || $value === '') {
                    return;
                }

                $variant = self::getVariant($get);

                if (! $variant) {
                    return;
                }

                try {
                    app(FlashSaleService::class)
                        ->validateQuantity(
                            $variant,
                            (int) $value,
                        );
                } catch (ValidationException $exception) {
                    $message = $exception
                        ->errors()['quantity_limit'][0] ?? null;

                    if ($message) {
                        $fail($message);
                    }
                }
            };
        };
    }

    protected static function getVariant(Get $get): ?Variant
    {
        $variantId = $get('variant_id') ?? $get('recordId');

        if (! $variantId) {
            return null;
        }

        return Variant::find($variantId);
    }
}
