<?php

namespace App\Filament\Resources\FraudProviders\Tables;

use App\Http\Controllers\Admin\FraudProviderController;
use App\Models\FraudProvider;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FraudProvidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('code')->searchable()->sortable(),
                IconColumn::make('is_enabled')->label('Enabled')->boolean(),
                IconColumn::make('is_available')->label('Available')->boolean(),
                TextColumn::make('connection_status')->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'connected' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('last_checked_at')->dateTime()
                    ->placeholder('Never tested')->sortable(),
                TextColumn::make('last_error')->limit(45)->placeholder('No error')->toggleable(),
            ])
            ->recordActions([
                Action::make('testConnection')
                    ->label('Test API')
                    ->icon('heroicon-o-signal')
                    ->requiresConfirmation()
                    ->modalDescription('This sends a safe connection request and does not check an order.')
                    ->action(function (FraudProvider $record): void {
                        $result = app(FraudProviderController::class)
                            ->testConnection($record);

                        $notification = Notification::make()
                            ->title($result['message']);

                        $result['connected']
                            ? $notification->success()
                            : $notification->danger();

                        $notification->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
