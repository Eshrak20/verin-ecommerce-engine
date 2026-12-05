<?php

namespace App\Filament\Resources\InventoryReservations\Schemas;

use App\Enums\InventoryReservationStatus;
use App\Models\InventoryReservation;
use App\Models\Variant;
use App\Services\StockService;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class InventoryReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('variant_id')
                    ->label('Variant')
                    ->options(
                        fn (?InventoryReservation $record) => Variant::withTrashed()
                            ->where(function (Builder $query) use ($record): void {
                                $query->withoutTrashed()->where('status', true)->whereHas('product');

                                if ($record) {
                                    $query->orWhereKey($record->variant_id);
                                }
                            })
                            ->with('historicalProduct:id,name')
                            ->get()
                            ->mapWithKeys(
                                fn (Variant $variant) => [
                                    $variant->id => "{$variant->historicalProduct->name} — {$variant->sku}",
                                ]
                            )
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if (! $state) {
                            $set('quantity', null);

                            return;
                        }

                        $variant = Variant::withTrashed()->find($state);

                        if (! $variant) {
                            $set('quantity', null);

                            return;
                        }

                        $availableStock = app(StockService::class)
                            ->getAvailableStock($variant);

                        $set('quantity', null);
                        $set('available_stock', $availableStock);
                    }),

                TextInput::make('available_stock')
                    ->label('Available Stock')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false)
                    ->default(0),

                TextInput::make('quantity')
                    ->label('Reserved Quantity')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->required()
                    ->live()
                    ->suffixAction(
                        Action::make('useAllAvailable')
                            ->label('Use Available')
                            ->icon('heroicon-o-check')
                            ->tooltip('Reserve all available stock')
                            ->action(function ($get, $set) {
                                $set(
                                    'quantity',
                                    $get('available_stock')
                                );
                            })
                    )
                    ->rules([
                        function ($get) {
                            return function (
                                string $attribute,
                                $value,
                                \Closure $fail
                            ) use ($get) {
                                $availableStock = (int) (
                                    $get('available_stock') ?? 0
                                );

                                if ((int) $value > $availableStock) {
                                    $fail(
                                        "Reserved quantity cannot be greater than available stock ({$availableStock})."
                                    );
                                }
                            };
                        },
                    ]),

                Select::make('status')
                    ->label('Status')
                    ->options(
                        collect(InventoryReservationStatus::cases())
                            ->mapWithKeys(
                                fn (
                                    InventoryReservationStatus $status
                                ) => [
                                    $status->value => $status->label(),
                                ]
                            )
                    )
                    ->default(
                        InventoryReservationStatus::RESERVED->value
                    )
                    ->required(),

                DateTimePicker::make('expires_at')
                    ->label('Expires At')
                    ->default(now()->addMinutes(30))
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d M, Y h:i A')
                    ->nullable()
                    ->suffixAction(
                        Action::make('today')
                            ->label('Now')
                            ->icon('heroicon-o-clock')
                            ->tooltip('Set expiration to now')
                            ->action(
                                fn ($set) => $set(
                                    'expires_at',
                                    now()
                                )
                            )
                    ),
            ]);
    }
}
