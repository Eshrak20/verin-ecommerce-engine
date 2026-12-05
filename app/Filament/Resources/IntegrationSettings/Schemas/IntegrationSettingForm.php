<?php

namespace App\Filament\Resources\IntegrationSettings\Schemas;

use App\Models\IntegrationSetting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IntegrationSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Integration')
                ->schema([
                    Select::make('key')
                        ->options([
                            'sslcommerz' => 'SSLCOMMERZ',
                            'manual_payment' => 'Manual Mobile Payment',
                            'fraud' => 'Fraud Protection',
                        ])
                        ->required()
                        ->live()
                        ->unique(ignoreRecord: true)
                        ->disabled(fn (?IntegrationSetting $record): bool => $record !== null),

                    Toggle::make('is_enabled')
                        ->label('Enable Integration')
                        ->default(false),

                    TextInput::make('credentials.store_id')
                        ->label('SSLCOMMERZ Store ID')
                        ->helperText('Leave blank to keep the existing saved credential.')
                        ->visible(fn ($get): bool => $get('key') === 'sslcommerz')
                        ->afterStateHydrated(
                            fn (TextInput $component) => $component->state(null)
                        )
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.store_password')
                        ->label('SSLCOMMERZ Store Password')
                        ->password()
                        ->revealable()
                        ->helperText('Leave blank to keep the existing saved credential.')
                        ->visible(fn ($get): bool => $get('key') === 'sslcommerz')
                        ->afterStateHydrated(
                            fn (TextInput $component) => $component->state(null)
                        )
                        ->dehydrated(fn ($state): bool => filled($state)),

                    Toggle::make('settings.sandbox')
                        ->label('Sandbox Mode')
                        ->default(true)
                        ->visible(fn ($get): bool => $get('key') === 'sslcommerz'),
                ])
                ->columns(2),
        ]);
    }
}
