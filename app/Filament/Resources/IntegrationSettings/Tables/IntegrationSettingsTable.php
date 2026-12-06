<?php

namespace App\Filament\Resources\IntegrationSettings\Tables;

use App\Filament\Filters\DateRangeFilter;
use App\Models\IntegrationSetting;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Notification\PushNotificationService;
use App\Services\Payment\SslcommerzPaymentService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Throwable;

class IntegrationSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->searchable(),
                IconColumn::make('is_enabled')
                    ->boolean(),
                TextColumn::make('connection_status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'connected' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('last_checked_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                DateRangeFilter::make(),
                //
            ])
            ->recordActions([
                Action::make('testConnection')
                    ->label('Test Firebase')
                    ->icon('heroicon-o-signal')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'firebase')
                    ->requiresConfirmation()
                    ->modalHeading('Test Firebase connection')
                    ->modalDescription('This validates the service account and Firebase Messaging permissions without sending a notification.')
                    ->action(function (IntegrationSetting $record): void {
                        try {
                            $result = app(PushNotificationService::class)->testFirebaseConnection();

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('Firebase connection successful')
                                ->body($result['message']." Project: {$result['project_id']}")
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                            ])->save();

                            Notification::make()
                                ->title('Firebase connection failed')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('testSslcommerzConnection')
                    ->label('Test SSLCOMMERZ')
                    ->icon('heroicon-o-credit-card')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'sslcommerz')
                    ->requiresConfirmation()
                    ->modalHeading('Test SSLCOMMERZ connection')
                    ->modalDescription('This checks the configured credentials and gateway reachability without creating a payment session.')
                    ->action(function (
                        IntegrationSetting $record,
                        SslcommerzPaymentService $payment,
                        IntegrationSettingsService $settings,
                    ): void {
                        try {
                            $result = $payment->testConnection($settings);

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('SSLCOMMERZ connection successful')
                                ->body($result['message'])
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                            ])->save();

                            Notification::make()
                                ->title('SSLCOMMERZ connection failed')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('testGoogleConnection')
                    ->label('Test Google OAuth')
                    ->icon('heroicon-o-globe-alt')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'google')
                    ->url(fn (): string => route('auth.google.redirect'))
                    ->openUrlInNewTab(),
                Action::make('testTelegramConnection')
                    ->label('Test Order Telegram')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'telegram_orders')
                    ->requiresConfirmation()
                    ->modalHeading('Test Telegram connection')
                    ->modalDescription('This validates the bot token and configured chat IDs without sending a message.')
                    ->action(function (IntegrationSetting $record): void {
                        try {
                            $result = app(PushNotificationService::class)->testTelegramConnection('orders');

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('Telegram connection successful')
                                ->body($result['message']." Bot: @{$result['bot']}")
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                            ])->save();

                            Notification::make()
                                ->title('Telegram connection failed')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('testStoreTelegramConnection')
                    ->label('Test Inventory Telegram')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'telegram_inventory')
                    ->requiresConfirmation()
                    ->modalHeading('Test inventory Telegram connection')
                    ->modalDescription('This validates the inventory/store bot token and configured chat IDs without sending a message.')
                    ->action(function (IntegrationSetting $record): void {
                        try {
                            $result = app(PushNotificationService::class)->testTelegramConnection('inventory');

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('Inventory Telegram connection successful')
                                ->body($result['message']." Bot: @{$result['bot']}")
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                            ])->save();

                            Notification::make()
                                ->title('Inventory Telegram connection failed')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('testSystemTelegramConnection')
                    ->label('Test System Telegram')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (IntegrationSetting $record): bool => $record->key === 'telegram_system')
                    ->requiresConfirmation()
                    ->modalHeading('Test system Telegram connection')
                    ->modalDescription('This validates the system bot token and configured chat IDs without sending a message.')
                    ->action(function (IntegrationSetting $record): void {
                        try {
                            $result = app(PushNotificationService::class)->testTelegramConnection('system');

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('System Telegram connection successful')
                                ->body($result['message']." Bot: @{$result['bot']}")
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                            ])->save();

                            Notification::make()
                                ->title('System Telegram connection failed')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
