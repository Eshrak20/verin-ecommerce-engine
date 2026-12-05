<?php

namespace App\Filament\Resources\Orders\Infolists;

use BackedEnum;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Order Information')
                ->columns(3)
                ->schema([
                    TextEntry::make('order_number')
                        ->label('Order Number')
                        ->copyable(),

                    TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state): string => str(
                                $state instanceof BackedEnum
                                    ? $state->value
                                    : $state
                            )->headline()->toString()
                        ),

                    TextEntry::make('created_at')
                        ->label('Placed At')
                        ->dateTime(),

                    TextEntry::make('payment_method')
                        ->label('Payment Method')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state): string => str(
                                $state instanceof BackedEnum
                                    ? $state->value
                                    : $state
                            )->headline()->toString()
                        ),

                    TextEntry::make('payment_status')
                        ->label('Payment Status')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state): string => str(
                                $state instanceof BackedEnum
                                    ? $state->value
                                    : $state
                            )->headline()->toString()
                        ),

                    TextEntry::make('currency')
                        ->label('Currency'),
                ]),

            Section::make('Payment Information')
                ->icon('heroicon-o-credit-card')
                ->columns(3)
                ->schema([
                    TextEntry::make('latestPayment.gateway')
                        ->label('Payment Gateway')
                        ->badge()
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.status')
                        ->label('Transaction Status')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state): string => str(
                                $state instanceof BackedEnum
                                    ? $state->value
                                    : $state
                            )->headline()->toString()
                        )
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.transaction_id')
                        ->label('Transaction ID')
                        ->copyable()
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.gateway_validation_id')
                        ->label('SSLCOMMERZ Validation ID')
                        ->copyable()
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.amount')
                        ->label('Payment Amount')
                        ->numeric(decimalPlaces: 2)
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.currency')
                        ->label('Payment Currency')
                        ->placeholder('Not available'),

                    TextEntry::make('latestPayment.paid_at')
                        ->label('Paid At')
                        ->dateTime()
                        ->placeholder('Not paid yet'),

                    TextEntry::make('latestPayment.manual_review_required')
                        ->label('Manual Review')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state): string => $state
                                ? 'Required'
                                : 'Not Required'
                        )
                        ->color(
                            fn ($state): string => $state
                                ? 'warning'
                                : 'success'
                        ),

                    TextEntry::make('latestPayment.manual_review_reason')
                        ->label('Manual Review Reason')
                        ->placeholder('No manual review reason')
                        ->columnSpanFull(),

                    TextEntry::make('latestPayment.gateway_response')
                        ->label('Gateway Response')
                        ->formatStateUsing(
                            fn ($state): string => is_array($state)
                                ? json_encode(
                                    $state,
                                    JSON_PRETTY_PRINT
                                        | JSON_UNESCAPED_UNICODE
                                )
                                : (string) ($state ?? 'No gateway response')
                        )
                        ->columnSpanFull(),
                ]),

            Section::make('Customer Information')
                ->columns(2)
                ->schema([
                    TextEntry::make('customer_name')
                        ->label('Customer Name')
                        ->copyable(),

                    TextEntry::make('customer_phone')
                        ->label('Phone')
                        ->copyable(),

                    TextEntry::make('customer_email')
                        ->label('Email')
                        ->placeholder('Not provided')
                        ->copyable(),

                    TextEntry::make('delivery_area')
                        ->label('Delivery Area')
                        ->formatStateUsing(
                            fn (?string $state): string => $state
                                ? str($state)->replace('_', ' ')
                                    ->headline()->toString()
                                : 'Not specified'
                        ),

                    TextEntry::make('shipping_address')
                        ->label('Shipping Address')
                        ->formatStateUsing(
                            fn ($state): string => is_array($state)
                                ? collect($state)
                                    ->map(
                                        fn ($value, $key) => str($key)->headline()
                                            .': '
                                            .(
                                                is_scalar($value)
                                                    ? (string) $value
                                                    : json_encode($value)
                                            )
                                    )
                                    ->implode("\n")
                                : (string) ($state ?? 'Not provided')
                        )
                        ->columnSpanFull()
                        ->html(false),

                    TextEntry::make('customer_note')
                        ->label('Customer Note')
                        ->placeholder('No note')
                        ->columnSpanFull(),

                    TextEntry::make('admin_note')
                        ->label('Internal Admin Note')
                        ->placeholder('No internal note')
                        ->columnSpanFull(),
                ]),

            Section::make('Order Items')
                ->schema([
                    RepeatableEntry::make('items')
                        ->label('')
                        ->columns(3)
                        ->schema([
                            TextEntry::make('product_name')
                                ->label('Product'),

                            TextEntry::make('variant_name')
                                ->label('Variant')
                                ->placeholder('Default variant'),

                            TextEntry::make('sku')
                                ->label('SKU')
                                ->copyable(),

                            TextEntry::make('quantity')
                                ->numeric(),

                            TextEntry::make('unit_price')
                                ->label('Unit Price')
                                ->money('BDT'),

                            TextEntry::make('line_total')
                                ->label('Line Total')
                                ->money('BDT'),
                        ]),
                ]),

            Section::make('Order Totals')
                ->columns(2)
                ->schema([
                    TextEntry::make('subtotal')
                        ->money('BDT'),

                    TextEntry::make('discount_amount')
                        ->label('Discount')
                        ->money('BDT'),

                    TextEntry::make('shipping_charge')
                        ->label('Delivery Charge')
                        ->money('BDT'),

                    TextEntry::make('tax_amount')
                        ->label('Tax')
                        ->money('BDT'),

                    TextEntry::make('total_amount')
                        ->label('Grand Total')
                        ->money('BDT')
                        ->weight('bold'),
                ]),

            Section::make('Automation & Delivery')
                ->columns(3)
                ->schema([
                    TextEntry::make('fraud_check_mode')
                        ->label('Fraud mode')->badge(),
                    TextEntry::make('latestFraudCheck.provider')
                        ->label('Fraud provider')->placeholder('Not checked'),
                    TextEntry::make('latestFraudCheck.score')
                        ->label('Fraud score')->numeric(decimalPlaces: 2)
                        ->placeholder('Not checked'),
                    TextEntry::make('latestFraudCheck.requires_review')
                        ->label('Manual review')
                        ->formatStateUsing(fn ($state): string => $state === null
                            ? 'Not checked'
                            : ($state ? 'Required' : 'Passed'))
                        ->badge(),
                    TextEntry::make('courier_booking_mode')
                        ->label('Courier mode')->badge(),
                    TextEntry::make('latestShipment.status')
                        ->label('Courier status')->badge()->placeholder('No parcel'),
                    TextEntry::make('latestShipment.tracking_code')
                        ->label('Tracking code')->copyable()->placeholder('No tracking code'),
                    TextEntry::make('cancellation_reason')
                        ->label('Cancellation reason')->placeholder('Not cancelled')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
