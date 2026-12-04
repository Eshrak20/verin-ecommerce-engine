<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_phone')
                    ->searchable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(
                        fn($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->formatStateUsing(
                        fn($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),

                TextColumn::make('payment_method')
                    ->formatStateUsing(
                        fn($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),
                TextColumn::make('latestPayment.gateway')
                    ->label('Gateway')
                    ->badge()
                    ->placeholder('—'),

                TextColumn::make('latestPayment.transaction_id')
                    ->label('Transaction ID')
                    ->copyable()
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('latestPayment.manual_review_required')
                    ->label('Manual Review')
                    ->badge()
                    ->formatStateUsing(
                        fn($state): string => $state
                            ? 'Required'
                            : 'No'
                    )
                    ->color(
                        fn($state): string => $state
                            ? 'warning'
                            : 'success'
                    ),
                TextColumn::make('delivery_area')
                    ->label('Delivery area')
                    ->formatStateUsing(
                        fn(?string $state): string => str($state ?? 'N/A')
                            ->replace('_', ' ')
                            ->headline()
                            ->toString()
                    ),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(
                        collect(OrderStatus::cases())
                            ->mapWithKeys(fn(OrderStatus $status) => [
                                $status->value => str($status->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('payment_status')
                    ->options(
                        collect(PaymentStatus::cases())
                            ->mapWithKeys(fn(PaymentStatus $status) => [
                                $status->value => str($status->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('payment_method')
                    ->options(
                        collect(PaymentMethod::cases())
                            ->mapWithKeys(fn(PaymentMethod $method) => [
                                $method->value => str($method->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('delivery_area')
                    ->options([
                        'inside_dhaka' => 'Inside Dhaka',
                        'outside_dhaka' => 'Outside Dhaka',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}