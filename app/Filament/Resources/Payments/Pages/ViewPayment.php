<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPayment extends ViewRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('backToPayments')
                ->label('Back to Payments')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(PaymentResource::getUrl('index')),
        ];
    }
}