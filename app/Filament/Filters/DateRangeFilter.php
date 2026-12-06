<?php

namespace App\Filament\Filters;

use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class DateRangeFilter
{
    public static function make(
        string $column = 'created_at',
        string $label = 'Created Date',
    ): Filter {
        return Filter::make("{$column}_date_range")
            ->label($label)
            ->schema([
                DatePicker::make('from')
                    ->label('From Date')
                    ->native(false)
                    ->closeOnDateSelection(),

                DatePicker::make('until')
                    ->label('To Date')
                    ->native(false)
                    ->closeOnDateSelection()
                    ->afterOrEqual('from'),
            ])
            ->query(
                function (Builder $query, array $data) use ($column): Builder {
                    return $query
                        ->when(
                            filled($data['from'] ?? null),
                            fn (Builder $query): Builder => $query->where(
                                $column,
                                '>=',
                                Carbon::parse($data['from'])->startOfDay(),
                            ),
                        )
                        ->when(
                            filled($data['until'] ?? null),
                            fn (Builder $query): Builder => $query->where(
                                $column,
                                '<=',
                                Carbon::parse($data['until'])->endOfDay(),
                            ),
                        );
                },
            );
    }
}
