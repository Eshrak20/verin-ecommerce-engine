<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\Orders\OrderResource;
use App\Jobs\CheckOrderFraud;
use App\Models\Order;
use App\Models\User;
use App\Services\Delivery\CourierShipmentService;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Order\OrderCancellationService;
use App\Services\Order\OrderNotificationService;
use App\Services\Order\OrderStatusService;
use App\Services\Payment\ManualPaymentReviewService;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with([
                'user:id,is_guest',
                'latestFraudCheck',
                'latestShipment',
                'latestPayment',
            ]))
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_type')
                    ->label('Customer Type')
                    ->badge()
                    ->state(fn (Order $record): string => match ($record->user?->is_guest) {
                        true => 'Guest',
                        false => 'Registered',
                        default => 'Unlinked',
                    }),

                TextColumn::make('customer_phone')
                    ->searchable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),

                TextColumn::make('payment_method')
                    ->formatStateUsing(
                        fn ($state): string => $state instanceof \BackedEnum
                            ? str($state->value)->headline()->toString()
                            : str($state)->headline()->toString()
                    ),
                TextColumn::make('latestPayment.gateway')
                    ->label('Gateway')
                    ->badge()
                    ->placeholder('—'),

                TextColumn::make('latestPayment.transaction_id')
                    ->label('Transaction ID')
                    ->copyable()
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('latestPayment.manual_review_required')
                    ->label('Manual Review')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string => $state
                            ? 'Required'
                            : 'No'
                    )
                    ->color(
                        fn ($state): string => $state
                            ? 'warning'
                            : 'success'
                    ),
                TextColumn::make('latestFraudCheck.score')
                    ->label('Fraud Score')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('Not checked'),
                TextColumn::make('latestFraudCheck.requires_review')
                    ->label('Fraud Review')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state === null
                        ? 'Not checked'
                        : ($state ? 'Required' : 'Passed'))
                    ->color(fn ($state): string => $state === null
                        ? 'gray'
                        : ($state ? 'warning' : 'success')),
                TextColumn::make('courier_booking_mode')
                    ->label('Courier Mode')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => str($state ?? 'manual')->headline()->toString()),
                TextColumn::make('delivery_area')
                    ->label('Delivery area')
                    ->formatStateUsing(
                        fn (?string $state): string => str($state ?? 'N/A')
                            ->replace('_', ' ')
                            ->headline()
                            ->toString()
                    ),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()
                    ->label('Archived orders')
                    ->trueLabel('Include archived orders')
                    ->falseLabel('Only archived orders'),

                SelectFilter::make('customer_type')
                    ->label('Customer Type')
                    ->options(['guest' => 'Guest', 'registered' => 'Registered'])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['value'] ?? null),
                        fn (Builder $orders): Builder => $orders->whereHas(
                            'user',
                            fn (Builder $users): Builder => $users->where('is_guest', $data['value'] === 'guest'),
                        ),
                    )),

                SelectFilter::make('status')
                    ->options(
                        collect(OrderStatus::cases())
                            ->mapWithKeys(fn (OrderStatus $status) => [
                                $status->value => str($status->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('payment_status')
                    ->options(
                        collect(PaymentStatus::cases())
                            ->mapWithKeys(fn (PaymentStatus $status) => [
                                $status->value => str($status->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('payment_method')
                    ->options(
                        collect(PaymentMethod::cases())
                            ->mapWithKeys(fn (PaymentMethod $method) => [
                                $method->value => str($method->value)
                                    ->headline()
                                    ->toString(),
                            ])
                            ->all()
                    ),

                SelectFilter::make('delivery_area')
                    ->options([
                        'inside_dhaka' => 'Inside Dhaka',
                        'outside_dhaka' => 'Outside Dhaka',
                    ]),
            ])
            ->recordUrl(
                fn (Order $record): ?string => $record->trashed()
                    ? null
                    : OrderResource::getUrl('view', ['record' => $record])
            )
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (Order $record): bool => ! $record->trashed()),
                Action::make('verifyPayment')
                    ->label('Verify Payment')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->authorize(fn (): bool => AuthorizesPermissions::check(
                        auth()->user() instanceof User ? auth()->user() : null,
                        'payments.verify_manual',
                    ))
                    ->visible(fn (Order $record): bool => ! $record->trashed()
                        && $record->payment_method === PaymentMethod::Manual
                        && $record->status === OrderStatus::PENDING
                        && $record->latestPayment?->status === PaymentStatus::PENDING
                        && $record->latestPayment->manual_review_required)
                    ->modalHeading('Verify manual payment')
                    ->modalDescription(fn (Order $record): string => sprintf(
                        'Transaction %s • %s • %s %s. Verify the transaction in the receiving account before saving.',
                        $record->latestPayment?->transaction_id ?? 'Not provided',
                        IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS[$record->latestPayment?->gateway] ?? ($record->latestPayment?->gateway ?? 'Unknown provider'),
                        $record->latestPayment?->currency ?? 'BDT',
                        $record->latestPayment?->amount ?? $record->total_amount,
                    ))
                    ->schema([
                        Select::make('decision')
                            ->label('Payment decision')
                            ->options([
                                'approve' => 'Approve payment',
                                'reject' => 'Reject payment and cancel order',
                            ])
                            ->helperText('Approval marks the payment as paid. The order confirms only when fraud review has passed.')
                            ->required()
                            ->native(false),
                        Textarea::make('manual_review_notes')
                            ->label('Review notes')
                            ->helperText('Record what you checked for audit history.')
                            ->required()
                            ->minLength(5)
                            ->maxLength(5000)
                            ->rows(4),
                    ])
                    ->action(function (Action $action, Order $record, array $data, ManualPaymentReviewService $service): void {
                        $reviewer = auth()->user();
                        abort_unless($reviewer instanceof User, 403);

                        $service->review(
                            $record->latestPayment,
                            $reviewer,
                            $data['decision'] === 'approve',
                            $data['manual_review_notes'],
                        );

                        $record->refresh()->load(['latestPayment', 'latestFraudCheck']);

                        $title = $data['decision'] === 'approve'
                            ? ($record->status === OrderStatus::CONFIRMED
                                ? 'Payment verified and order confirmed'
                                : 'Payment verified; waiting for fraud review')
                            : 'Payment rejected and order cancelled';

                        $action->successNotificationTitle($title);
                        $action->success();
                    }),
                Action::make('checkFraud')
                    ->label('Check Fraud')
                    ->icon('heroicon-o-shield-check')
                    ->color('warning')
                    ->visible(fn (Order $record): bool => ! $record->trashed()
                        && $record->status === OrderStatus::PENDING
                        && $record->fraud_check_mode !== 'skipped')
                    ->requiresConfirmation()
                    ->action(function (Order $record): void {
                        try {
                            CheckOrderFraud::dispatchSync($record->id);
                            Notification::make()->title('Fraud check completed')->success()->send();
                        } catch (\Throwable $exception) {
                            Notification::make()->title('Fraud check failed')
                                ->body($exception->getMessage())->danger()->send();
                        }
                    }),
                Action::make('confirmOrder')
                    ->label('Confirm Order')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Order $record): bool => ! $record->trashed()
                        && $record->status === OrderStatus::PENDING
                        && ($record->fraud_check_mode === 'skipped'
                            || ($record->latestFraudCheck?->status?->value === 'completed'
                                && ! $record->latestFraudCheck->requires_review)))
                    ->requiresConfirmation()
                    ->action(function (Order $record): void {
                        try {
                            app(OrderStatusService::class)->changeStatus(
                                orderId: $record->id,
                                newStatus: OrderStatus::CONFIRMED,
                                changedBy: auth()->id(),
                                source: 'admin',
                                note: 'Order confirmed after fraud review.',
                            );
                            Notification::make()->title('Order confirmed')->success()->send();
                        } catch (\Throwable $exception) {
                            Notification::make()->title('Order could not be confirmed')
                                ->body($exception->getMessage())->danger()->send();
                        }
                    }),
                Action::make('approveAndConfirm')
                    ->label('Review & Confirm')
                    ->icon('heroicon-o-hand-thumb-up')
                    ->color('danger')
                    ->visible(fn (Order $record): bool => ! $record->trashed()
                        && $record->status === OrderStatus::PENDING
                        && $record->latestFraudCheck?->requires_review === true)
                    ->requiresConfirmation()
                    ->modalHeading('Override fraud review?')
                    ->modalDescription('This records an admin override and confirms the order despite the threshold.')
                    ->action(function (Order $record): void {
                        try {
                            app(OrderStatusService::class)->changeStatus(
                                orderId: $record->id,
                                newStatus: OrderStatus::CONFIRMED,
                                changedBy: auth()->id(),
                                source: 'admin',
                                note: 'Admin approved order after fraud review override.',
                                allowFraudReviewOverride: true,
                            );
                            Notification::make()->title('Order approved and confirmed')->success()->send();
                        } catch (\Throwable $exception) {
                            Notification::make()->title('Order could not be confirmed')
                                ->body($exception->getMessage())->danger()->send();
                        }
                    }),
                Action::make('bookCourier')
                    ->label('Book Courier')
                    ->icon('heroicon-o-truck')
                    ->visible(fn (Order $record): bool => ! $record->trashed()
                        && $record->status === OrderStatus::CONFIRMED
                        && $record->courier_booking_mode === 'manual'
                        && ! $record->latestShipment)
                    ->action(function (Order $record): void {
                        $shipment = app(CourierShipmentService::class)
                            ->queueForOrder($record, force: true);

                        $shipment
                            ? Notification::make()->title('Courier booking queued')->success()->send()
                            : Notification::make()->title('Courier booking is unavailable')->warning()->send();
                    }),
                Action::make('sendCustomerEmail')
                    ->label('Email customer')
                    ->icon('heroicon-o-envelope')
                    ->color('info')
                    ->authorize(fn (): bool => AuthorizesPermissions::check(
                        auth()->user() instanceof User ? auth()->user() : null,
                        'orders.send_customer_email',
                    ))
                    ->visible(fn (Order $record): bool => ! $record->trashed() && filled($record->customer_email))
                    ->form([
                        Textarea::make('custom_message')
                            ->label('Personal message (optional)')
                            ->helperText('This message will appear above the order summary.')
                            ->maxLength(2000)
                            ->rows(5),
                    ])
                    ->modalHeading('Send order email to customer')
                    ->modalDescription(fn (Order $record): string => 'Send a confirmation update to '.$record->customer_email.'.')
                    ->action(function (Order $record, array $data, OrderNotificationService $service): void {
                        $sent = $service->sendCustomerConfirmation(
                            $record->loadMissing('items'),
                            $data['custom_message'] ?? null,
                        );

                        $sent
                            ? Notification::make()->title('Customer email queued')->success()->send()
                            : Notification::make()->title('Customer email could not be sent')->body('The order has no valid customer email.')->warning()->send();
                    }),
                Action::make('cancelOrder')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Order $record): bool => ! $record->trashed() && in_array($record->status, [
                        OrderStatus::PENDING,
                        OrderStatus::CONFIRMED,
                        OrderStatus::PROCESSING,
                    ], true))
                    ->form([
                        Textarea::make('reason')->required()->maxLength(1000),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Order $record, array $data): void {
                        try {
                            app(OrderCancellationService::class)->cancelByAdmin(
                                order: $record,
                                userId: (int) auth()->id(),
                                reason: $data['reason'],
                            );
                            Notification::make()->title('Order cancelled')->success()->send();
                        } catch (\Throwable $exception) {
                            Notification::make()->title('Order could not be cancelled')
                                ->body($exception->getMessage())->danger()->send();
                        }
                    }),
                EditAction::make()
                    ->visible(fn (Order $record): bool => ! $record->trashed()),
                RestoreAction::make()
                    ->label('Restore')
                    ->visible(fn (Order $record): bool => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected orders')
                        ->modalHeading('Archive selected orders')
                        ->modalDescription('Hide the selected orders from the main list while keeping their full history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected orders')
                        ->modalHeading('Restore selected orders'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
