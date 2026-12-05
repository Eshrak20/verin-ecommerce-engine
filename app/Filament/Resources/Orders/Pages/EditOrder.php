<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\Order\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Services\Order\OrderStatusService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function handleRecordUpdate(
        Model $record,
        array $data,
    ): Model {
        $requestedStatus = OrderStatus::tryFrom((string) ($data['status'] ?? ''));

        if ($requestedStatus && $requestedStatus !== $record->status) {
            app(OrderStatusService::class)->changeStatus(
                orderId: $record->id,
                newStatus: $requestedStatus,
                changedBy: auth()->id(),
                source: 'admin',
                note: 'Order status updated from the admin panel.',
            );

            unset($data['status']);
        }

        $record->update($data);

        return $record->refresh();
    }
}
