<?php

namespace App\Filament\Resources\CourierShipments;

use App\Enums\Delivery\CourierShipmentStatus;
use App\Filament\Resources\CourierShipments\Pages\ManageCourierShipments;
use App\Jobs\BookCourierShipment;
use App\Models\CourierShipment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourierShipmentResource extends Resource
{
    protected static ?string $model = CourierShipment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static string|\UnitEnum|null $navigationGroup = 'System Settings';

    protected static ?int $navigationSort = 35;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order.order_number')
                    ->label('Order')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('courierProvider.name')
                    ->label('Provider')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string => $state instanceof BackedEnum
                            ? $state->label()
                            : str($state)->headline()->toString()
                    )
                    ->color(fn ($state): string => $state instanceof CourierShipmentStatus
                        ? $state->color()
                        : 'gray'),
                TextColumn::make('consignment_id')
                    ->label('Consignment')
                    ->copyable()
                    ->placeholder('Not booked'),
                TextColumn::make('tracking_code')
                    ->label('Tracking')
                    ->copyable()
                    ->placeholder('Not available'),
                TextColumn::make('cod_amount')
                    ->label('COD')
                    ->money('BDT'),
                TextColumn::make('failure_reason')
                    ->label('Last Error')
                    ->limit(50)
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('retryBooking')
                    ->label('Book / Reconcile')
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->visible(fn (CourierShipment $record): bool => ! in_array(
                        $record->status,
                        [
                            CourierShipmentStatus::BOOKED,
                            CourierShipmentStatus::PICKED_UP,
                            CourierShipmentStatus::IN_TRANSIT,
                            CourierShipmentStatus::DELIVERED,
                        ],
                        true,
                    ))
                    ->action(fn (CourierShipment $record): mixed => BookCourierShipment::dispatch($record->id)
                    ),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCourierShipments::route('/'),
        ];
    }
}
