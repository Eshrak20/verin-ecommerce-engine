<?php

namespace App\Filament\Resources\CourierProviders\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourierProviderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Provider')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Use steadfast (recommended) or ST for Steadfast Courier.')
                        ->maxLength(50),

                    Toggle::make('is_enabled')
                        ->label('Enable courier')
                        ->default(false),

                    Toggle::make('is_available')
                        ->label('Available for booking')
                        ->default(false),
                ])
                ->columns(2),

            Section::make('API Credentials')
                ->description(
                    'Leave a credential blank to keep the saved value. '.
                        'Saved credentials are not displayed for security reasons.'
                )
                ->schema([
                    TextInput::make('credentials.api_key')
                        ->label('API Key')
                        ->password()
                        ->revealable(false)
                        ->autocomplete('off')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.secret_key')
                        ->label('Secret Key')
                        ->password()
                        ->revealable(false)
                        ->autocomplete('new-password')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    KeyValue::make('settings')
                        ->label('Additional settings')
                        ->helperText('Optional provider settings. For Steadfast, delivery_type 0 = home delivery and 1 = hub/point pickup. Leave empty for home delivery.')
                        ->keyLabel('Setting')
                        ->valueLabel('Value')
                        ->addActionLabel('Add setting'),
                ]),
        ]);
    }
}
