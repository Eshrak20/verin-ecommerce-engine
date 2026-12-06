<?php

namespace App\Filament\Resources\Payments;

use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Filament\Resources\Payments\Pages\ViewPayment;
use App\Models\Payment;
use App\Models\User;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Payment\ManualPaymentReviewService;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static string|\UnitEnum|null $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Payments';

    protected static ?string $modelLabel = 'Payment';

    protected static ?string $pluralModelLabel = 'Payments';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Payment Information')
                ->schema([
                    TextEntry::make('id')
                        ->label('Payment ID'),

                    TextEntry::make('order_id')
                        ->label('Order ID'),

                    TextEntry::make('payment_method')
                        ->formatStateUsing(fn ($state) => $state?->value ?? $state),

                    TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state?->value ?? $state),

                    TextEntry::make('amount')
                        ->money('BDT'),

                    TextEntry::make('currency'),

                    TextEntry::make('gateway')
                        ->label('Provider')
                        ->formatStateUsing(fn (string $state): string => IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS[$state] ?? $state),

                    TextEntry::make('transaction_id'),

                    TextEntry::make('gateway_session_id'),

                    TextEntry::make('gateway_validation_id'),

                    TextEntry::make('paid_at')
                        ->dateTime(),

                    TextEntry::make('failed_at')
                        ->dateTime(),
                ])
                ->columns(2),

            Section::make('Manual Review')
                ->schema([
                    TextEntry::make('manual_review_required')
                        ->label('Review Required')
                        ->badge()
                        ->formatStateUsing(
                            fn (bool $state): string => $state
                                ? 'Needs Review'
                                : 'Reviewed / Not Required'
                        )
                        ->color(
                            fn (bool $state): string => $state
                                ? 'warning'
                                : 'success'
                        ),

                    TextEntry::make('manual_review_reason')
                        ->label('Review Reason')
                        ->placeholder('No review reason recorded.')
                        ->columnSpanFull(),

                    TextEntry::make('manual_review_notes')
                        ->label('Administrator Notes')
                        ->placeholder('No review notes recorded.')
                        ->columnSpanFull(),

                    TextEntry::make('manualReviewer.name')
                        ->label('Reviewed By')
                        ->placeholder('Not reviewed'),

                    TextEntry::make('manual_reviewed_at')
                        ->label('Reviewed At')
                        ->dateTime()
                        ->placeholder('Not reviewed'),
                ])
                ->columns(2),

            Section::make('Gateway Response')
                ->schema([
                    TextEntry::make('gateway_response')
                        ->label('Stored Response')
                        ->formatStateUsing(
                            fn ($state) => $state
                                ? json_encode(
                                    $state,
                                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                                )
                                : 'No gateway response'
                        )
                        ->columnSpanFull(),
                ])
                ->collapsed(),

            Section::make('Timestamps')
                ->schema([
                    TextEntry::make('created_at')->dateTime(),
                    TextEntry::make('updated_at')->dateTime(),
                ])
                ->columns(2)
                ->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('order_id')
                    ->label('Order')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('transaction_id')
                    ->label('Transaction')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('payment_method')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state?->value ?? $state),

                TextColumn::make('gateway')
                    ->label('Provider')
                    ->formatStateUsing(fn (string $state): string => IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS[$state] ?? $state),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state?->value ?? $state)
                    ->color(fn ($state) => match ($state) {
                        PaymentStatus::PAID => 'success',
                        PaymentStatus::PENDING => 'warning',
                        PaymentStatus::FAILED,
                        PaymentStatus::CANCELLED => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('amount')
                    ->money('BDT')
                    ->sortable(),

                IconColumn::make('manual_review_required')
                    ->label('Review')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('success'),

                TextColumn::make('manual_review_reason')
                    ->label('Review Reason')
                    ->limit(35)
                    ->toggleable(),

                TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()
                    ->label('Archived payments')
                    ->trueLabel('Include archived payments')
                    ->falseLabel('Only archived payments'),

                SelectFilter::make('status')
                    ->options(
                        collect(PaymentStatus::cases())
                            ->mapWithKeys(fn (PaymentStatus $status) => [
                                $status->value => str($status->value)
                                    ->replace('_', ' ')
                                    ->title()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('manual_review_required')
                    ->label('Manual Review')
                    ->options([
                        '1' => 'Needs Review',
                        '0' => 'Reviewed / Not Required',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] === null) {
                            return;
                        }

                        $query->where(
                            'manual_review_required',
                            (bool) $data['value'],
                        );
                    }),
            ])
            ->recordUrl(
                fn (Payment $record): ?string => $record->trashed()
                    ? null
                    : static::getUrl('view', ['record' => $record])
            )
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (Payment $record): bool => ! $record->trashed()),

                Action::make('verifyManualPayment')
                    ->label('Verify Manual Payment')
                    ->icon('heroicon-o-check-circle')
                    ->authorize(fn (): bool => AuthorizesPermissions::check(
                        auth()->user() instanceof User ? auth()->user() : null,
                        'payments.verify_manual',
                    ))
                    ->visible(fn (Payment $record): bool => ! $record->trashed()
                        && $record->payment_method === PaymentMethod::Manual
                        && $record->status === PaymentStatus::PENDING
                        && $record->manual_review_required)
                    ->modalDescription(fn (Payment $record): string => sprintf(
                        'Check transaction %s in the receiving %s account for %s %s before approving.',
                        $record->transaction_id,
                        IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS[$record->gateway] ?? $record->gateway,
                        $record->currency,
                        $record->amount,
                    ))
                    ->schema([
                        Select::make('decision')
                            ->options([
                                'approve' => 'Approve payment and confirm order',
                                'reject' => 'Reject payment and cancel order',
                            ])
                            ->required(),
                        Textarea::make('manual_review_notes')
                            ->label('Review Notes')
                            ->required()
                            ->maxLength(5000),
                    ])
                    ->successNotificationTitle('Manual payment reviewed')
                    ->action(function (Action $action, Payment $record, array $data, ManualPaymentReviewService $service): void {
                        $reviewer = auth()->user();
                        abort_unless($reviewer instanceof User, 403);

                        $service->review(
                            $record,
                            $reviewer,
                            $data['decision'] === 'approve',
                            $data['manual_review_notes'],
                        );

                        $action->success();
                    }),

                Action::make('resolveReview')
                    ->label('Mark as Reviewed')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Payment $record): bool => ! $record->trashed()
                        && $record->manual_review_required && $record->payment_method !== PaymentMethod::Manual
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Review Payment')
                    ->modalDescription(
                        'This only records that the payment has been reviewed. It will not confirm the order or change its payment status.'
                    )
                    ->schema([
                        Textarea::make('manual_review_notes')
                            ->label('Review Notes')
                            ->required()
                            ->minLength(5)
                            ->maxLength(5000)
                            ->rows(4)
                            ->placeholder(
                                'Explain what you checked and what action was taken.'
                            ),
                    ])
                    ->action(function (
                        Payment $record,
                        array $data,
                    ): void {
                        DB::transaction(function () use ($record, $data): void {
                            $payment = Payment::query()
                                ->lockForUpdate()
                                ->findOrFail($record->id);

                            if (! $payment->manual_review_required || $payment->payment_method === PaymentMethod::Manual) {
                                throw ValidationException::withMessages([
                                    'payment' => 'This payment has already been reviewed.',
                                ]);
                            }

                            $payment->manual_review_required = false;
                            $payment->manual_review_notes =
                                $data['manual_review_notes'];
                            $payment->manual_reviewed_at = now();
                            $payment->manual_reviewed_by = auth()->id();

                            $payment->save();
                        });

                        Notification::make()
                            ->title('Payment review recorded')
                            ->body(
                                'The review flag has been cleared. The order status was not changed.'
                            )
                            ->success()
                            ->send();
                    }),

                RestoreAction::make()
                    ->label('Restore')
                    ->visible(fn (Payment $record): bool => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected payments')
                        ->modalHeading('Archive selected payments')
                        ->modalDescription('Hide the selected payments from the main list while keeping their transaction history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected payments')
                        ->modalHeading('Restore selected payments'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'view' => ViewPayment::route('/{record}'),
        ];
    }
}
