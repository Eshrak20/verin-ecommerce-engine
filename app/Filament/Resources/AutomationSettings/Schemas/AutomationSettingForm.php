<?php

namespace App\Filament\Resources\AutomationSettings\Schemas;

use App\Enums\AutomationMode;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AutomationSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('scope')
                    ->required()
                    ->default('global'),
                Select::make('mode')
                    ->options(AutomationMode::class)
                    ->default('manual')
                    ->required(),
                Toggle::make('auto_fraud_check')
                    ->required(),
                Toggle::make('auto_confirm_orders')
                    ->required(),
                Toggle::make('auto_book_courier')
                    ->required(),
                TextInput::make('fraud_review_threshold')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(40),
                Select::make('active_courier_provider_id')
                    ->relationship(
                        name: 'activeCourierProvider',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query
                            ->where('is_enabled', true)
                            ->where('is_available', true),
                    )
                    ->searchable()
                    ->preload(),
                Select::make('fallback_courier_provider_id')
                    ->relationship('fallbackCourierProvider', 'name'),
                Toggle::make('auto_fallback_enabled')
                    ->required(),
            ]);
    }
}
