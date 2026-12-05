<?php

namespace App\Filament\Resources\FraudProviders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FraudProviderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Fraud checker')
                ->schema([
                    TextInput::make('name')->required()->maxLength(100),
                    TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->default('fraudbd')
                        ->helperText('Use fraudbd for FraudBD. Additional drivers can be added later.'),
                    Toggle::make('is_enabled')->label('Enable service')->default(false),
                    Toggle::make('is_available')->label('Available for checks')->default(true),
                ])->columns(2),
            Section::make('API credentials')
                ->description('Credentials are encrypted. Leave the API key blank to keep the saved value.')
                ->schema([
                    TextInput::make('credentials.api_key')
                        ->label('FraudBD API key')
                        ->password()
                        ->revealable(false)
                        ->autocomplete('off')
                        ->dehydrated(fn ($state): bool => filled($state)),
                    Toggle::make('settings.sandbox')
                        ->label('Use FraudBD sandbox')
                        ->default(true),
                ])->columns(2),
        ]);
    }
}
