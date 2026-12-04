<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('order_id')
                    ->relationship('order', 'id')
                    ->required(),
                Select::make('payment_method')
                    ->options(PaymentMethod::class)
                    ->required(),
                Select::make('status')
                    ->options(PaymentStatus::class)
                    ->default('pending')
                    ->required(),
                Toggle::make('manual_review_required')
                    ->required(),
                Textarea::make('manual_review_reason')
                    ->columnSpanFull(),
                DateTimePicker::make('manual_reviewed_at'),
                TextInput::make('manual_reviewed_by')
                    ->numeric(),
                TextInput::make('gateway'),
                TextInput::make('transaction_id'),
                TextInput::make('gateway_session_id'),
                TextInput::make('gateway_validation_id'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('BDT'),
                TextInput::make('gateway_response'),
                DateTimePicker::make('paid_at'),
                DateTimePicker::make('failed_at'),
            ]);
    }
}
