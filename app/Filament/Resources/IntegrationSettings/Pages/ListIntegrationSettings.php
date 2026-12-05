<?php

namespace App\Filament\Resources\IntegrationSettings\Pages;

use App\Filament\Resources\IntegrationSettings\IntegrationSettingResource;
use App\Models\User;
use App\Services\Integration\IntegrationSettingsService;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ListRecords;

class ListIntegrationSettings extends ListRecords
{
    protected static string $resource = IntegrationSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('checkoutPaymentMethods')
                ->label('Checkout Payment Methods')
                ->icon('heroicon-o-credit-card')
                ->authorize(fn (): bool => AuthorizesPermissions::check(
                    auth()->user() instanceof User ? auth()->user() : null,
                    'integration_settings.edit',
                ))
                ->fillForm(fn (IntegrationSettingsService $settings): array => [
                    'sslcommerz' => $settings->sslcommerzEnabled(),
                    'manual_payment' => $settings->manualPaymentEnabled(),
                ])
                ->schema([
                    Toggle::make('sslcommerz')->label('Enable SSLCOMMERZ'),
                    Toggle::make('manual_payment')
                        ->label('Enable Manual bKash / Nagad')
                        ->helperText('Customers submit their provider and transaction ID. Review the payment in Payments.'),
                ])
                ->successNotificationTitle('Checkout payment methods updated')
                ->action(function (Action $action, array $data, IntegrationSettingsService $settings): void {
                    $settings->setCheckoutPaymentMethods($data['sslcommerz'], $data['manual_payment']);
                    $action->success();
                }),

            CreateAction::make(),
        ];
    }
}
