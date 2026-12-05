<?php

namespace App\Filament\Resources\IntegrationSettings\Schemas;

use App\Models\IntegrationSetting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                            'notifications' => 'Firebase & Telegram Notifications',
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

                    TextInput::make('credentials.firebase_api_key')
                        ->label('Firebase Web API Key')
                        ->helperText('Public Firebase web configuration value used by the PWA.')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_project_id')
                        ->label('Firebase Project ID')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_messaging_sender_id')
                        ->label('Firebase Messaging Sender ID')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_app_id')
                        ->label('Firebase App ID')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_vapid_public_key')
                        ->label('Firebase Web Push VAPID Public Key')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_server_key')
                        ->label('Firebase FCM Server Key')
                        ->password()
                        ->revealable()
                        ->helperText('Required for server-to-device delivery. Firebase API key alone cannot send pushes.')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.telegram_bot_token')
                        ->label('Telegram Bot Token')
                        ->password()
                        ->revealable()
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    Textarea::make('settings.telegram_chat_ids')
                        ->label('Telegram Admin Chat IDs')
                        ->helperText('Separate multiple chat IDs with commas or spaces.')
                        ->visible(fn ($get): bool => $get('key') === 'notifications')
                        ->columnSpanFull(),

                    TextInput::make('settings.firebase_auth_domain')
                        ->label('Firebase Auth Domain')
                        ->visible(fn ($get): bool => $get('key') === 'notifications'),

                    TextInput::make('settings.firebase_storage_bucket')
                        ->label('Firebase Storage Bucket')
                        ->visible(fn ($get): bool => $get('key') === 'notifications'),
                ])
                ->columns(2),
        ]);
    }
}
