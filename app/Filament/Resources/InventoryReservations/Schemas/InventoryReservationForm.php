<?php

namespace App\Filament\Resources\InventoryReservations\Schemas;

use App\Enums\InventoryReservationStatus;
use App\Models\InventoryReservation;
use App\Models\Variant;
use App\Services\StockService;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class InventoryReservationForm
{
    public static function configure(
        Schema $schema,
        bool $isEditing = false,
    ): Schema {
        return $schema
            ->components([
                Section::make('Inventory Reservation')
                    ->description(
                        $isEditing
                            ? 'Update the reserved quantity, status, or expiration time.'
                            : 'Reserve available stock for an order or manual hold.'
                    )
                    ->schema(self::fields($isEditing))
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * @return array<int, Field>
     */
    private static function fields(bool $isEditing): array
    {
        return [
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
                            fn (Variant $variant): array => [
                                $variant->id => "{$variant->historicalProduct->name} — {$variant->sku}",
                            ]
                        )
                )
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, $set, $get, ?InventoryReservation $record) use ($isEditing): void {
                    if (! $state) {
                        $set('quantity', null);
                        $set('available_stock', 0);

                        return;
                    }

                    $variant = Variant::withTrashed()->find($state);

                    if (! $variant) {
                        $set('quantity', null);
                        $set('available_stock', 0);

                        return;
                    }

                    $availableStock = self::availableStock(
                        $variant,
                        $isEditing ? $record : null,
                    );

                    $set('quantity', $isEditing ? $get('quantity') : null);
                    $set('available_stock', $availableStock);
                }),

            TextInput::make('available_stock')
                ->label('Available Stock')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->default(
                    fn (?InventoryReservation $record): float => $record?->variant
                        ? self::availableStock($record->variant, $record)
                        : 0,
                ),

            TextInput::make('quantity')
                ->label('Reserved Quantity')
                ->numeric()
                ->minValue(1)
                ->required()
                ->live()
                ->suffixAction(
                    Action::make('useAllAvailable')
                        ->label('Use Available')
                        ->icon('heroicon-o-check')
                        ->tooltip('Reserve all available stock')
                        ->action(fn ($get, $set): mixed => $set(
                            'quantity',
                            $get('available_stock')
                        ))
                )
                ->rules([
                    function ($get): \Closure {
                        return function (
                            string $attribute,
                            $value,
                            \Closure $fail
                        ) use ($get): void {
                            $availableStock = (float) ($get('available_stock') ?? 0);

                            if ((float) $value > $availableStock) {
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
                            fn (InventoryReservationStatus $status): array => [
                                $status->value => $status->label(),
                            ]
                        )
                )
                ->default(InventoryReservationStatus::RESERVED->value)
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
                        ->action(fn ($set): mixed => $set('expires_at', now()))
                ),
        ];
    }

    private static function availableStock(
        Variant $variant,
        ?InventoryReservation $record = null,
    ): float {
        $availableStock = (float) app(StockService::class)
            ->getAvailableStock($variant);

        if (
            $record?->variant_id === $variant->id
            && $record->status === InventoryReservationStatus::RESERVED
            && (! $record->expires_at || $record->expires_at->isFuture())
        ) {
            $availableStock += (float) $record->quantity;
        }

        return $availableStock;
    }
}
