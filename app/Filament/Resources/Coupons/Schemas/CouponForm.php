<?php

namespace App\Filament\Resources\Coupons\Schemas;

use App\Filament\Resources\Coupons\Tables\CouponProductsTable;
use App\Models\Coupon;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Coupon Information')
                ->description('Configure the coupon and discount rules.')
                ->icon('heroicon-o-ticket')
                ->schema([
                    TextInput::make('code')
                        ->label('Coupon Code')
                        ->placeholder('e.g. SAVE20')
                        ->required()
                        ->maxLength(64)
                        ->dehydrateStateUsing(
                            fn (?string $state): string => Str::upper(trim((string) $state))
                        )
                        ->unique(ignoreRecord: true)
                        ->suffixAction(
                            Action::make('generateCode')
                                ->label('Generate')
                                ->icon('heroicon-o-sparkles')
                                ->tooltip('Generate a unique coupon code')
                                ->action(function (Set $set): void {
                                    do {
                                        $code = 'SAVE-'.Str::upper(
                                            Str::random(8)
                                        );
                                    } while (
                                        Coupon::query()
                                            ->where('code', $code)
                                            ->exists()
                                    );

                                    $set('code', $code);
                                })
                        )
                        ->helperText(
                            'Enter a custom code or generate one automatically.'
                        ),

                    TextInput::make('name')
                        ->label('Coupon Name')
                        ->placeholder('October Special Sale')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Select::make('scope')
                        ->label('Applies To')
                        ->options([
                            'order' => 'Entire Order',
                            'product' => 'Selected Products',
                        ])
                        ->required()
                        ->native(false)
                        ->live(),

                    Select::make('discount_type')
                        ->label('Discount Type')
                        ->options([
                            'fixed' => 'Fixed Amount (৳)',
                            'percentage' => 'Percentage (%)',
                        ])
                        ->required()
                        ->native(false)
                        ->live(),

                    TextInput::make('discount_value')
                        ->label('Discount Value')
                        ->numeric()
                        ->minValue(0.01)
                        ->required()
                        ->suffix(
                            fn ($get): string => $get('discount_type') === 'percentage'
                                ? '%'
                                : '৳'
                        ),

                    TextInput::make('max_discount_amount')
                        ->label('Maximum Discount')
                        ->numeric()
                        ->minValue(0)
                        ->nullable()
                        ->prefix('৳')
                        ->visible(
                            fn ($get): bool => $get('discount_type') === 'percentage'
                        ),

                    TextInput::make('min_order_amount')
                        ->label('Minimum Eligible Subtotal')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->required()
                        ->prefix('৳'),

                    ModalTableSelect::make('products')
                        ->label('Eligible Products')
                        ->relationship('products', 'name')
                        ->multiple()
                        ->tableConfiguration(CouponProductsTable::class)
                        ->helperText(
                            'Open the product table to search, filter, and select eligible products.'
                        )
                        ->visible(
                            fn ($get): bool => $get('scope') === 'product'
                        )
                        ->required(
                            fn ($get): bool => $get('scope') === 'product'
                        )
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Usage Limits')
                ->description('Control coupon redemption.')
                ->icon('heroicon-o-chart-bar')
                ->schema([
                    TextInput::make('usage_limit')
                        ->label('Total Usage Limit')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->nullable()
                        ->placeholder('Unlimited'),

                    TextInput::make('usage_limit_per_user')
                        ->label('Limit Per Customer')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->nullable()
                        ->placeholder('Unlimited'),
                ])
                ->columns(2)
                ->collapsible(),

            Section::make('Coupon Schedule')
                ->description('Configure the start and expiry dates.')
                ->icon('heroicon-o-calendar-days')
                ->schema([
                    DateTimePicker::make('starts_at')
                        ->label('Start Date & Time')
                        ->placeholder('Select start date and time')
                        ->native(false)
                        ->seconds(false)
                        ->displayFormat('d M Y, h:i A')
                        ->nullable(),

                    DateTimePicker::make('expires_at')
                        ->label('Expiry Date & Time')
                        ->placeholder('Select expiry date and time')
                        ->native(false)
                        ->seconds(false)
                        ->displayFormat('d M Y, h:i A')
                        ->nullable()
                        ->after('starts_at'),

                    Toggle::make('is_active')
                        ->label('Coupon Active')
                        ->default(true)
                        ->onColor('success')
                        ->offColor('danger')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Below-Cost Approval')
                ->description(
                    'Manage approval for campaigns that may sell below stock cost.'
                )
                ->icon('heroicon-o-shield-check')
                ->schema([
                    // ! Here later included the admin only
                    // Toggle::make('requires_below_cost_approval')
                    //     ->label('Below-Cost Campaign')
                    //     ->default(false)
                    //     ->disabled(
                    //         fn (): bool =>
                    //             ! Gate::allows('approve below-cost coupons')
                    //     )
                    //     ->dehydrated(
                    //         fn (): bool =>
                    //             Gate::allows('approve below-cost coupons')
                    //     ),

                    Toggle::make('requires_below_cost_approval')
                        ->label('Below-Cost Campaign')
                        ->default(false)
                        ->helperText(
                            'Enable this when the coupon is intended to permit below-cost sales.'
                        ),

                    Placeholder::make('approval_status_display')
                        ->label('Approval Status')
                        ->content(
                            fn (?Coupon $record): string => $record?->approved_at
                                ? 'Approved'
                                : 'Not approved'
                        ),

                    Textarea::make('approval_reason')
                        ->label('Approval Reason')
                        ->rows(3)
                        ->visible(
                            fn (?Coupon $record): bool => (bool) $record?->approved_at
                        )
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),

                    Placeholder::make('approved_by_display')
                        ->label('Approved By')
                        ->content(
                            fn (?Coupon $record): string => $record?->approver?->name ?? 'Not approved'
                        )
                        ->visible(
                            fn (?Coupon $record): bool => (bool) $record?->approved_at
                        ),
                ])
                ->columns(2)
                ->collapsible(),
        ]);
    }
}
