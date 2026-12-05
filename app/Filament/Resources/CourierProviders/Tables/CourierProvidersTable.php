<?php

namespace App\Filament\Resources\CourierProviders\Tables;

use App\Models\CourierProvider;
use App\Services\Delivery\Drivers\SteadfastApiClient;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Throwable;

class CourierProvidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('code')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_enabled')
                    ->label('Enabled')
                    ->boolean(),

                IconColumn::make('is_available')
                    ->label('Booking Available')
                    ->boolean(),

                TextColumn::make('connection_status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'connected' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('last_checked_at')
                    ->dateTime()
                    ->placeholder('Never tested')
                    ->sortable(),

                TextColumn::make('last_error')
                    ->label('Last Error')
                    ->limit(40)
                    ->placeholder('No error')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('testConnection')
                    ->label('Test API')
                    ->icon('heroicon-o-signal')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalHeading('Test Steadfast API')
                    ->modalDescription(
                        'This checks authenticated API access. It does not create a parcel.'
                    )
                    ->action(function (CourierProvider $record): void {
                        if (! in_array(
                            strtolower(trim($record->code)),
                            ['steadfast', 'st'],
                            true,
                        )) {
                            Notification::make()
                                ->title('Connection test not implemented')
                                ->body(
                                    'A connection tester has not been configured for this provider.'
                                )
                                ->warning()
                                ->send();

                            return;
                        }

                        $credentials = $record->credentials ?? [];

                        if (
                            ! filled($credentials['api_key'] ?? null) ||
                            ! filled($credentials['secret_key'] ?? null)
                        ) {
                            Notification::make()
                                ->title('API credentials required')
                                ->body(
                                    'Edit this provider and enter both API Key and Secret Key first.'
                                )
                                ->warning()
                                ->send();

                            return;
                        }

                        try {
                            app(SteadfastApiClient::class)
                                ->testCredentials($record);

                            $record->forceFill([
                                'connection_status' => 'connected',
                                'last_checked_at' => now(),
                                'last_error' => null,
                            ])->save();

                            Notification::make()
                                ->title('API connection successful')
                                ->body(
                                    'Credentials were accepted. Courier booking remains controlled separately.'
                                )
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            $record->forceFill([
                                'connection_status' => 'failed',
                                'last_checked_at' => now(),
                                'last_error' => $exception->getMessage(),
                                'is_available' => false,
                            ])->save();

                            Notification::make()
                                ->title('API connection failed')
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
