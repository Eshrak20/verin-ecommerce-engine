<?php

namespace App\Filament\Resources\AutomationSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class AutomationSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Overall workflow')
                    ->description('Manual pauses operational automation. Automatic uses the configured rules. Custom lets each automation area be controlled independently.')
                    ->schema([
                        TextInput::make('scope')
                            ->label('Configuration name')
                            ->helperText('Use “global” for the active store-wide configuration.')
                            ->required()
                            ->default('global'),
                        Select::make('mode')
                            ->label('Overall order mode')
                            ->options([
                                'manual' => 'Manual — pause operational automation',
                                'automatic' => 'Automatic — use configured automation rules',
                                'custom' => 'Custom — control each automation area independently',
                            ])
                            ->helperText('Manual overrides Fraud and Courier modes and prevents automatic operational actions. Use Custom for mixed workflows.')
                            ->default('manual')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if ($state === 'automatic') {
                                    $set('fraud_mode', 'automatic');
                                    $set('courier_mode', 'automatic');
                                }

                                if ($state === 'manual') {
                                    $set('fraud_mode', 'manual');
                                    $set('courier_mode', 'manual');
                                    $set('auto_confirm_orders', false);
                                }
                            })
                            ->native(false),
                    ])->columns(2),

                Section::make('Fraud checking')
                    ->description('Decides whether customer phone numbers are checked by a fraud provider before confirmation.')
                    ->schema([
                        Select::make('fraud_mode')
                            ->label('Fraud checking mode')
                            ->options([
                                'automatic' => 'Automatic — check after every eligible new order',
                                'manual' => 'Manual — use “Check Fraud” from the Orders list',
                                'skipped' => 'Disabled — do not call a fraud API for new orders',
                            ])
                            ->helperText('Automatic checks can hold an order when the fraud risk reaches the threshold. Manual checks never confirm an order by themselves.')
                            ->default('manual')
                            ->required()
                            ->disabled(fn (Get $get): bool => $get('mode') !== 'custom')
                            ->dehydrated()
                            ->native(false),
                        Select::make('active_fraud_provider_id')
                            ->label('Primary fraud provider')
                            ->helperText('The first fraud API used for the phone check.')
                            ->relationship(
                                name: 'activeFraudProvider',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('is_enabled', true)
                                    ->where('is_available', true),
                            )
                            ->searchable()
                            ->preload(),
                        Toggle::make('auto_fraud_fallback_enabled')
                            ->label('Enable fraud fallback')
                            ->helperText('If the primary provider fails, try the fallback provider.')
                            ->default(false)
                            ->required(),
                        Select::make('fallback_fraud_provider_id')
                            ->label('Fallback fraud provider')
                            ->helperText('Used only when fallback is enabled and the primary provider fails.')
                            ->relationship('fallbackFraudProvider', 'name')
                            ->searchable()
                            ->preload(),
                        Toggle::make('auto_confirm_orders')
                            ->label('Auto-confirm after fraud passes')
                            ->helperText('Automatic fraud mode only. Orders still wait for manual payment approval when payment is pending.')
                            ->default(false)
                            ->disabled(fn (Get $get): bool => $get('mode') === 'manual')
                            ->dehydrated()
                            ->required(),
                        TextInput::make('fraud_review_threshold')
                            ->label('Fraud review threshold (%)')
                            ->helperText('Fraud-risk scores at or above this percentage, or delivery-success scores below it, stop automatic confirmation.')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(40),
                    ])->columns(2),

                Section::make('Courier booking')
                    ->description('Controls whether confirmed orders are sent to the configured courier API. Use Disabled for parcels handled completely outside the courier API.')
                    ->schema([
                        Select::make('courier_mode')
                            ->label('Courier booking mode')
                            ->options([
                                'automatic' => 'Automatic — book courier after confirmation',
                                'manual' => 'Manual — admin confirms, then booking is queued',
                                'skipped' => 'Disabled — manual parcel, no courier API call',
                            ])
                            ->helperText('This setting is independent from fraud checking. For example, fraud can be automatic while courier booking is manual.')
                            ->default('manual')
                            ->required()
                            ->disabled(fn (Get $get): bool => $get('mode') !== 'custom')
                            ->dehydrated()
                            ->native(false),
                        Select::make('active_courier_provider_id')
                            ->label('Primary courier provider')
                            ->helperText('The courier used when automatic or manual booking is requested.')
                            ->relationship(
                                name: 'activeCourierProvider',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('is_enabled', true)
                                    ->where('is_available', true),
                            )
                            ->searchable()
                            ->preload(),
                        Toggle::make('auto_fallback_enabled')
                            ->label('Enable courier fallback')
                            ->helperText('Keep this enabled only when a courier fallback driver is configured.')
                            ->default(false)
                            ->required(),
                        Select::make('fallback_courier_provider_id')
                            ->label('Fallback courier provider')
                            ->helperText('Reserved for courier fallback handling.')
                            ->relationship('fallbackCourierProvider', 'name')
                            ->searchable()
                            ->preload(),
                    ])->columns(2),

                Section::make('Order email notifications')
                    ->description('Control automatic customer confirmations and which admin roles receive order activity emails. Leave roles empty to use ORDER_NOTIFICATION_EMAIL from the environment.')
                    ->schema([
                        Toggle::make('auto_customer_order_confirmation_email')
                            ->label('Automatically email customer after confirmation')
                            ->default(true)
                            ->required(),
                        Toggle::make('auto_admin_order_request_email')
                            ->label('Email admins when a new order is requested')
                            ->default(true)
                            ->required(),
                        Toggle::make('auto_admin_order_confirmation_email')
                            ->label('Email admins when an order is confirmed')
                            ->default(true)
                            ->required(),
                        Select::make('admin_order_notification_roles')
                            ->label('Admin notification roles')
                            ->options(fn (): array => Role::query()
                                ->orderBy('name')
                                ->pluck('name', 'name')
                                ->all())
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->helperText('Only active users assigned to these roles receive automatic admin emails.'),
                    ])->columns(2),
            ]);
    }
}
