<?php

namespace App\Filament\Resources\Coupons\Pages;

use App\Filament\Resources\Coupons\CouponResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['code'] = mb_strtoupper(trim($data['code']));
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        // Creating an approval request never counts as approval.
        $data['approved_by'] = null;
        $data['approved_at'] = null;
        $data['approval_reason'] = null;

        if (! Gate::allows('approve below-cost coupons')) {
            $data['requires_below_cost_approval'] = false;
        }

        return $data;
    }
}
