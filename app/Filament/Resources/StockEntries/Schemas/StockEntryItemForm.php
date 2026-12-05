<?php

namespace App\Filament\Resources\StockEntries\Schemas;

use App\Filament\Resources\StockEntries\Schemas\Components\VariantUnitField;
use App\Models\StockEntryItem;
use App\Models\Variant;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Fieldset;
use Illuminate\Database\Eloquent\Builder;

class StockEntryItemForm
{
    public static function schema(): array
    {
        return [
            Hidden::make('show_notes')
                ->default(false)
                ->dehydrated(false),

            Select::make('variant_id')
                ->label('Variant')
                ->options(
                    fn (?StockEntryItem $record) => Variant::withTrashed()
                        ->where(function (Builder $query) use ($record): void {
                            $query->withoutTrashed()->whereHas('product');

                            if ($record) {
                                $query->orWhereKey($record->variant_id);
                            }
                        })
                        ->with(['historicalProduct', 'unit'])
                        ->get()
                        ->mapWithKeys(
                            fn (Variant $variant) => [
                                $variant->id => "{$variant->historicalProduct->name} — {$variant->sku}"
                                    .($variant->unit
                                        ? " ({$variant->unit->symbol})"
                                        : ''),
                            ]
                        )
                )
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->columnSpanFull(),

            Fieldset::make('Cost')
                ->schema([
                    TextInput::make('quantity')
                        ->label('Quantity')
                        ->numeric()
                        ->minValue(0.001)
                        ->required()
                        ->live(),

                    VariantUnitField::make(),

                    TextInput::make('unit_cost')
                        ->label('Unit Cost')
                        ->numeric()
                        ->minValue(0)
                        ->required()
                        ->live()
                        ->suffixAction(
                            Action::make('calculateTotal')
                                ->label('Calculate Total')
                                ->icon('heroicon-o-calculator')
                                ->tooltip('Calculate Total Cost')
                                ->action(function ($get, $set): void {
                                    $quantity = (float) (
                                        $get('quantity') ?? 0
                                    );

                                    $unitCost = (float) (
                                        $get('unit_cost') ?? 0
                                    );

                                    $set(
                                        'total_cost',
                                        number_format(
                                            $quantity * $unitCost,
                                            2,
                                            '.',
                                            ''
                                        )
                                    );
                                })
                        ),

                    TextInput::make('total_cost')
                        ->label('Total Cost')
                        ->numeric()
                        ->disabled()
                        ->dehydrated()
                        ->formatStateUsing(
                            fn ($state, $get) => number_format(
                                (float) ($get('quantity') ?? 0)
                                    * (float) ($get('unit_cost') ?? 0),
                                2,
                                '.',
                                ''
                            )
                        ),
                ])
                ->columns(4)
                ->columnSpanFull(),

            Textarea::make('notes')
                ->label('Notes')
                ->rows(6)
                ->columnSpanFull()
                ->visible(
                    fn ($get): bool => $get('show_notes') === true
                ),

            Actions::make([
                Action::make('addNote')
                    ->label('Add Note')
                    ->icon('heroicon-o-plus')
                    ->visible(
                        fn ($get): bool => ! $get('show_notes')
                    )
                    ->action(
                        fn ($set) => $set('show_notes', true)
                    ),

                Action::make('hideNote')
                    ->label('Hide Note')
                    ->icon('heroicon-o-minus')
                    ->visible(
                        fn ($get): bool => $get('show_notes') === true
                    )
                    ->action(
                        fn ($set) => $set('show_notes', false)
                    ),
            ]),
        ];
    }
}
