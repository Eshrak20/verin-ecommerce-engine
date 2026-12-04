<?php

namespace App\Filament\Resources\FlashSales\Schemas\FlashSale;

use App\Models\Variant;
use App\Services\FlashSaleService;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\ValidationException;

class FlashSalePriceField
{
    public static function make(): TextInput
    {
        return TextInput::make('sale_price')
            ->label('Flash Sale Price')
            ->numeric()
            ->prefix('৳')
            ->required()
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

        $service = app(FlashSaleService::class);

        $unitCost = $service->getUnitCost($variant);

        if ($unitCost === null) {
            return '⚠️ No unit cost available. Flash Sale is not allowed.';
        }

        return sprintf(
            'Must be greater than ৳%s and lower than ৳%s.',
            number_format($unitCost, 2),
            number_format((float) $variant->sale_price, 2)
        );
    }

    protected static function validationRule(): \Closure
    {
        return function (Get $get) {
            return function (
                string $attribute,
                mixed $value,
                \Closure $fail
            ) use ($get): void {
                $variant = self::getVariant($get);

                if (! $variant || $value === null || $value === '') {
                    return;
                }

                try {
                    app(FlashSaleService::class)
                        ->validateVariant(
                            $variant,
                            (float) $value,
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

    protected static function getVariant(Get $get): ?Variant
    {
        $variantId = $get('variant_id') ?? $get('recordId');

        if (! $variantId) {
            return null;
        }

        return Variant::find($variantId);
    }
}
