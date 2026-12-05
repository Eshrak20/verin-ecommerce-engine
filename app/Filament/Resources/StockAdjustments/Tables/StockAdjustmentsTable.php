<?php

namespace App\Filament\Resources\StockAdjustments\Tables;

use App\Enums\StockAdjustmentReason;
use App\Filament\Resources\StockAdjustments\StockAdjustmentResource;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Services\StockAdjustmentApprovalService;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use RuntimeException;

class StockAdjustmentsTable
{
    /**
     * Format timestamps consistently.
     */
    private static function formatDateTime(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Carbon::parse($value)->format('d M Y, h:i A');
    }

    /**
     * Configure the stock adjustments table.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Adjustment ID')
                    ->copyable()
                    ->copyMessage('Adjustment ID copied')
                    ->copyMessageDuration(1500)
                    ->sortable(),

                TextColumn::make('reference_no')
                    ->label('Reference No.')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Reference number copied')
                    ->copyMessageDuration(1500),

                TextColumn::make('stockEntry.reference_no')
                    ->label('Stock Entry')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->placeholder('N/A'),

                TextColumn::make('reason')
                    ->badge()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        // 'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('creator.name')
                    ->label('Created By')
                    ->searchable()
                    ->placeholder('Unknown user')
                    ->description(
                        fn (StockAdjustment $record): string => $record->creator?->roles
                            ?->pluck('name')
                            ->implode(', ') ?: 'No role assigned'
                    ),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->formatStateUsing(
                        fn ($state): ?string => self::formatDateTime($state)
                    )
                    ->placeholder('Not available')
                    ->sortable(),

                TextColumn::make('updater.name')
                    ->label('Updated By')
                    ->searchable()
                    ->placeholder('Unknown user')
                    ->description(
                        fn (StockAdjustment $record): string => $record->updater?->roles
                            ?->pluck('name')
                            ->implode(', ') ?: 'No role assigned'
                    ),

                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->formatStateUsing(
                        fn ($state): ?string => self::formatDateTime($state)
                    )
                    ->placeholder('Not available')
                    ->sortable(),

                TextColumn::make('approver.name')
                    ->label('Approved By')
                    ->searchable()
                    ->placeholder('Not approved')
                    ->description(
                        fn (StockAdjustment $record): string => $record->approver?->roles
                            ?->pluck('name')
                            ->implode(', ') ?: (
                                $record->approver
                                ? 'No role assigned'
                                : 'Awaiting approval'
                            )
                    ),

                TextColumn::make('approved_at')
                    ->label('Approved At')
                    ->formatStateUsing(
                        fn ($state): ?string => self::formatDateTime($state)
                    )
                    ->placeholder('Awaiting approval')
                    ->sortable(),
            ])
            ->recordUrl(
                fn (StockAdjustment $record): ?string => $record->status === 'pending'
                    && StockAdjustmentResource::canEdit($record)
                    ? StockAdjustmentResource::getUrl('edit', [
                        'record' => $record,
                    ])
                    : StockAdjustmentResource::getUrl('view', [
                        'record' => $record,
                    ])
            )
            ->filters([
                TrashedFilter::make()
                    ->label('Archived adjustments')
                    ->trueLabel('Include archived adjustments')
                    ->falseLabel('Only archived adjustments'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        // 'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('reason')
                    ->label('Reason')
                    ->options(
                        collect(StockAdjustmentReason::cases())
                            ->mapWithKeys(
                                fn (StockAdjustmentReason $reason): array => [
                                    $reason->value => $reason->name,
                                ]
                            )
                            ->all()
                    )
                    ->searchable(),

                Filter::make('created_at')
                    ->label('Created Date & Time')
                    ->schema([
                        DateTimePicker::make('created_from')
                            ->label('From Date & Time')
                            ->placeholder('Select start date and time')
                            ->seconds(false)
                            ->native(false)
                            ->closeOnDateSelection(false),

                        DateTimePicker::make('created_until')
                            ->label('To Date & Time')
                            ->placeholder('Select end date and time')
                            ->seconds(false)
                            ->native(false)
                            ->afterOrEqual('created_from'),
                    ])
                    ->query(
                        function (Builder $query, array $data): Builder {
                            return $query
                                ->when(
                                    $data['created_from'] ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder => $query->where(
                                        'created_at',
                                        '>=',
                                        $date
                                    )
                                )
                                ->when(
                                    $data['created_until'] ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder => $query->where(
                                        'created_at',
                                        '<=',
                                        $date
                                    )
                                );
                        }
                    ),
            ])
            ->recordActions([
                ViewAction::make(),

                EditAction::make()
                    ->visible(
                        fn (StockAdjustment $record): bool => $record->status === 'pending'
                    ),

                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->visible(fn (StockAdjustment $record): bool => $record->status === 'approved')
                    ->url(fn (StockAdjustment $record): string => route('stock-adjustments.pdf', ['stockAdjustment' => $record]))
                    ->openUrlInNewTab(),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Stock Adjustment')
                    ->modalDescription(
                        'Approving this adjustment will update stock quantities. This action cannot be undone.'
                    )
                    ->visible(
                        fn (StockAdjustment $record): bool => $record->status === 'pending'
                    )
                    ->action(
                        function (StockAdjustment $record, StockAdjustmentApprovalService $approvalService): void {
                            $user = auth()->user();

                            if (
                                ! $user instanceof User
                                || ! AuthorizesPermissions::check(
                                    $user,
                                    'stock_adjustments.approve'
                                )
                            ) {
                                Notification::make()
                                    ->title('Approval permission required')
                                    ->body(
                                        'You do not have permission to approve stock adjustments. Please contact your administrator if you need access.'
                                    )
                                    ->warning()
                                    ->send();

                                return;
                            }

                            try {
                                $approvalService->approve($record);

                                Notification::make()
                                    ->title('Stock adjustment approved')
                                    ->body(
                                        'The adjustment was approved and stock quantities have been updated successfully.'
                                    )
                                    ->success()
                                    ->send();
                            } catch (AuthorizationException $exception) {
                                Notification::make()
                                    ->title('Approval not allowed')
                                    ->body($exception->getMessage())
                                    ->warning()
                                    ->send();
                            } catch (RuntimeException $exception) {
                                Notification::make()
                                    ->title('Stock adjustment failed')
                                    ->body($exception->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected adjustments')
                        ->modalHeading('Archive selected stock adjustments')
                        ->modalDescription('Hide the selected adjustments from the main list while keeping their history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected adjustments')
                        ->modalHeading('Restore selected stock adjustments'),
                ]),
            ]);
    }
}
