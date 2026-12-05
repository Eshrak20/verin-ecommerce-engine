<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParcelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'order_number' => $this->order->order_number,
            'courier' => $this->courierProvider?->name,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'tracking_code' => $this->tracking_code,
            'consignment_id' => $this->consignment_id,
            'booked_at' => $this->booked_at,
            'delivered_at' => $this->delivered_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
