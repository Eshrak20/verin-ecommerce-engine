<?php

namespace App\Filament\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Coupon Code')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->description(fn (Coupon $record): string => $record->name),

                TextColumn::make('scope')
                    ->label('Applies To')
                    ->badge()
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'order' => 'Entire Order',
                            'product' => 'Selected Products',
                            default => Str::headline($state ?? 'Unknown'),
                        }
                    )
                    ->color(
                        fn (?string $state): string =>
                            $state === 'product' ? 'info' : 'gray'
                    )
                    ->sortable(),

                TextColumn::make('discount_type')
                    ->label('Discount Type')
                    ->badge()
                    ->formatStateUsing(
                        fn (?string $state): string =>
                            $state === 'percentage' ? 'Percentage' : 'Fixed'
                    )
                    ->color(
                        fn (?string $state): string =>
                            $state === 'percentage' ? 'success' : 'info'
                    ),

                TextColumn::make('discount_value')
                    ->label('Discount Value')
                    ->formatStateUsing(
                        fn ($state, Coupon $record): string =>
                            $record->discount_type === 'percentage'
                                ? number_format((float) $state, 2) . '%'
                                : '৳' . number_format((float) $state, 2)
                    )
                    ->sortable(),

                TextColumn::make('min_order_amount')
                    ->label('Minimum Order')
                    ->formatStateUsing(
                        fn ($state): string =>
                            '৳' . number_format((float) $state, 2)
                    )
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('usages_count')
                    ->label('Reserved / Used')
                    ->numeric()
                    ->description(
                        fn (Coupon $record): string =>
                            $record->usage_limit !== null
                                ? 'Limit: ' . number_format(
                                    (int) $record->usage_limit
                                )
                                : 'Unlimited'
                    ),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('starts_at')
                    ->label('Starts At')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Immediately')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('expires_at')
                    ->label('Expires At')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('No expiry')
                    ->sortable(),

                TextColumn::make('approval_status')
                    ->label('Below-Cost Approval')
                    ->state(
                        fn (Coupon $record): string =>
                            $record->approved_at
                                ? 'Approved'
                                : (
                                    $record->requires_below_cost_approval
                                        ? 'Pending'
                                        : 'Not Required'
                                )
                    )
                    ->badge()
                    ->color(
                        fn (Coupon $record): string =>
                            $record->approved_at
                                ? 'success'
                                : (
                                    $record->requires_below_cost_approval
                                        ? 'warning'
                                        : 'gray'
                                )
                    )
                    ->toggleable(),

                TextColumn::make('approver.name')
                    ->label('Approved By')
                    ->placeholder('Not approved')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(CouponsFilters::make())
            ->recordActions([
                Action::make('approveBelowCost')
                    ->label('Approve Below-Cost')
                    ->icon('heroicon-o-shield-check')
                    ->color('warning')
                    ->visible(
                        fn (Coupon $record): bool =>
                            Gate::allows('approve below-cost coupons')
                            && $record->requires_below_cost_approval
                            && ! $record->approved_at
                    )
                    ->form([
                        \Filament\Forms\Components\Textarea::make(
                            'approval_reason'
                        )
                            ->label('Approval Reason')
                            ->required()
                            ->minLength(10)
                            ->maxLength(2000),
                    ])
                    ->modalHeading('Approve Below-Cost Campaign')
                    ->requiresConfirmation()
                    ->action(function (
                        Coupon $record,
                        array $data
                    ): void {
                        abort_unless(
                            Gate::allows('approve below-cost coupons'),
                            403
                        );

                        abort_unless(
                            $record->requires_below_cost_approval,
                            422
                        );

                        abort_if(
                            $record->approved_at,
                            422,
                            'This coupon has already been approved.'
                        );

                        $record->forceFill([
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'approval_reason' => $data['approval_reason'],
                            'updated_by' => auth()->id(),
                        ])->save();
                    }),

                Action::make('revokeApproval')
                    ->label('Revoke Approval')
                    ->icon('heroicon-o-shield-exclamation')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(
                        fn (Coupon $record): bool =>
                            Gate::allows('approve below-cost coupons')
                            && (bool) $record->approved_at
                    )
                    ->action(function (Coupon $record): void {
                        abort_unless(
                            Gate::allows('approve below-cost coupons'),
                            403
                        );

                        $record->forceFill([
                            'approved_by' => null,
                            'approved_at' => null,
                            'approval_reason' => null,
                            'updated_by' => auth()->id(),
                        ])->save();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }
}
