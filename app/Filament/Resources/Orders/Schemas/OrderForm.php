<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_phone')
                            ->tel()
                            ->required()
                            ->maxLength(30),

                        TextInput::make('customer_email')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('delivery_area')
                            ->disabled()
                            ->dehydrated(false),

                        Textarea::make('shipping_address_display')
                            ->label('Shipping Address')
                            ->formatStateUsing(
                                fn ($state, $record) => $record
                                    ? json_encode(
                                        $record->shipping_address,
                                        JSON_PRETTY_PRINT
                                        | JSON_UNESCAPED_UNICODE
                                    )
                                    : null
                            )
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),

                        Textarea::make('customer_note')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),

                        Textarea::make('admin_note')
                            ->label('Internal Admin Note')
                            ->columnSpanFull(),

                        Select::make('fraud_check_mode')
                            ->label('Fraud checking')
                            ->options([
                                'automatic' => 'Automatic API check',
                                'manual' => 'Manual check from order list',
                                'skipped' => 'Skip API check',
                            ])
                            ->helperText('Automatic calls the configured provider after checkout. Manual adds a Check Fraud button. Skip does not call any fraud API for this order.')
                            ->default('manual')
                            ->required()
                            ->native(false),

                        Select::make('courier_booking_mode')
                            ->label('Courier booking')
                            ->options([
                                'automatic' => 'Automatic Steadfast booking',
                                'manual' => 'Manual booking',
                                'skipped' => 'Manual parcel / no courier API',
                            ])
                            ->helperText('Automatic books after confirmation. Manual books only after an admin confirms. Skip is for parcels handled without the courier API.')
                            ->default('manual')
                            ->required()
                            ->native(false),
                    ]),

                Section::make('Order Summary')
                    ->columns(3)
                    ->schema([
                        TextInput::make('order_number')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('status')
                            ->label('Order Status')
                            ->disabled(fn (?Order $record): bool => $record?->payment_method === PaymentMethod::Manual
                                && $record->payment_status === PaymentStatus::PENDING)
                            ->options(
                                collect(OrderStatus::cases())
                                    ->mapWithKeys(fn (OrderStatus $status) => [
                                        $status->value => $status->label(),
                                    ])
                                    ->toArray()
                            )
                            ->required()
                            ->native(false),

                        Select::make('payment_status')
                            ->label('Payment Status')
                            ->disabled(fn (?Order $record): bool => $record?->payment_method === PaymentMethod::Manual)
                            ->helperText(fn (?Order $record): ?string => $record?->payment_method === PaymentMethod::Manual
                                ? 'Review this payment from the Payments screen.'
                                : null)
                            ->options(
                                collect(PaymentStatus::cases())
                                    ->mapWithKeys(fn (PaymentStatus $status) => [
                                        $status->value => $status->label(),
                                    ])
                                    ->toArray()
                            )
                            ->required()
                            ->native(false),

                        TextInput::make('subtotal')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('discount_amount')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('shipping_charge')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('tax_amount')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('total_amount')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('currency')
                            ->disabled()
                            ->dehydrated(false),
                    ]),
            ]);
    }
}
