<?php

namespace App\Filament\Resources\StockEntries\Schemas\Components;

use App\Models\Variant;
use Filament\Forms\Components\TextInput;

class VariantUnitField
{
    public static function make(): TextInput
    {
        return TextInput::make('variant_unit')
            ->label('Unit')
            ->disabled()
            ->dehydrated(false)
            ->live()
            ->formatStateUsing(
                function ($state, $get): ?string {
                    $variantId = $get('variant_id');

                    if (! $variantId) {
                        return null;
                    }

                    return Variant::withTrashed()
                        ->with('unit')
                        ->find($variantId)
                        ?->unit
                        ?->symbol;
                }
            );
    }
}
