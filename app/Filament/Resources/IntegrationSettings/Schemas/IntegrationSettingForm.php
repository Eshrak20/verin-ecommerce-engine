<?php

namespace App\Filament\Resources\IntegrationSettings\Schemas;

use App\Models\IntegrationSetting;
use Filament\Forms\Components\FileUpload;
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
                            'google' => 'Google Login',
                            'fraud' => 'Fraud Protection',
                            'firebase' => 'Firebase Push Notifications',
                            'telegram_orders' => 'Telegram - Order Notifications',
                            'telegram_inventory' => 'Telegram - Inventory & Store Notifications',
                            'telegram_system' => 'Telegram - System Notifications',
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

                    TextInput::make('credentials.client_id')
                        ->label('Google Client ID')
                        ->helperText('Create this in Google Cloud Console as a Web application credential.')
                        ->visible(fn ($get): bool => $get('key') === 'google')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.client_secret')
                        ->label('Google Client Secret')
                        ->password()
                        ->revealable()
                        ->helperText('Leave blank when editing to keep the saved secret.')
                        ->visible(fn ($get): bool => $get('key') === 'google')
                        ->afterStateHydrated(
                            fn (TextInput $component) => $component->state(null)
                        )
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('settings.redirect_uri')
                        ->label('Google Redirect URI')
                        ->default(fn (): string => url('/auth/google/callback'))
                        ->helperText('Add this exact URI to the Google OAuth client.')
                        ->url()
                        ->required(fn ($get): bool => $get('key') === 'google')
                        ->visible(fn ($get): bool => $get('key') === 'google'),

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
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_project_id')
                        ->label('Firebase Project ID')
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_messaging_sender_id')
                        ->label('Firebase Messaging Sender ID')
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_app_id')
                        ->label('Firebase App ID')
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    TextInput::make('credentials.firebase_vapid_public_key')
                        ->label('Firebase Web Push VAPID Public Key')
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state)),

                    FileUpload::make('credentials.firebase_service_account_path')
                        ->label('Firebase Service Account JSON')
                        ->disk('local')
                        ->directory('firebase-service-accounts')
                        ->acceptedFileTypes(['application/json', 'text/json'])
                        ->maxSize(100)
                        ->helperText('Upload the Firebase service-account JSON file. It is stored privately and never returned by an API.')
                        ->visible(fn ($get): bool => $get('key') === 'firebase')
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->afterStateHydrated(function (FileUpload $component): void {
                            $component->state(null);
                        }),

                    TextInput::make('credentials.telegram_bot_token')
                        ->label('Telegram Bot Token')
                        ->password()
                        ->revealable()
                        ->visible(fn ($get): bool => in_array($get('key'), ['telegram_orders', 'telegram_inventory', 'telegram_system'], true))
                        ->dehydrated(fn ($state): bool => filled($state)),

                    Textarea::make('settings.telegram_chat_ids')
                        ->label('Telegram Admin Chat IDs')
                        ->helperText('Separate multiple chat IDs with commas or spaces.')
                        ->visible(fn ($get): bool => in_array($get('key'), ['telegram_orders', 'telegram_inventory', 'telegram_system'], true))
                        ->columnSpanFull(),

                    TextInput::make('settings.firebase_auth_domain')
                        ->label('Firebase Auth Domain')
                        ->visible(fn ($get): bool => $get('key') === 'firebase'),

                    TextInput::make('settings.firebase_storage_bucket')
                        ->label('Firebase Storage Bucket')
                        ->visible(fn ($get): bool => $get('key') === 'firebase'),
                ])
                ->columns(2),
        ]);
    }
}
