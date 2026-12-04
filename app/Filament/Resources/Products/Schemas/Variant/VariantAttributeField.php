<?php

namespace App\Filament\Resources\Products\Schemas\Variant;

use App\Models\AttributeValue;
use Filament\Forms\Components\Select;

class VariantAttributeField
{
    public static function make(): Select
    {
        return Select::make('attributeValues')
            ->label('Attributes')
            ->multiple()
            ->searchable()
            ->preload()
            ->relationship(
                'attributeValues',
                'value',
                modifyQueryUsing: function ($query) {
                    $query->with([
                        'attribute',
                        'unit',
                    ]);
                }
            )
            ->getOptionLabelFromRecordUsing(
                fn (AttributeValue $record): string =>
                    self::formatLabel($record)
            )
            ->getSearchResultsUsing(
                fn (string $search): array =>
                    self::search($search)
            );
    }

    protected static function search(string $search): array
    {
        return AttributeValue::query()
            ->with([
                'attribute',
                'unit',
            ])
            ->where(function ($query) use ($search) {
                $query
                    ->where(
                        'value',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'attribute',
                        function ($query) use ($search) {
                            $query->where(
                                'name',
                                'like',
                                "%{$search}%"
                            );
                        }
                    )
                    ->orWhereHas(
                        'unit',
                        function ($query) use ($search) {
                            $query
                                ->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'symbol',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
            })
            ->limit(50)
            ->get()
            ->mapWithKeys(
                fn (AttributeValue $record) => [
                    $record->id => self::formatLabel($record),
                ]
            )
            ->toArray();
    }

    protected static function formatLabel(
        AttributeValue $record
    ): string {
        return $record->attribute->name
            . ': '
            . $record->value
            . ($record->unit
                ? ' ' . $record->unit->symbol
                : '');
    }
}