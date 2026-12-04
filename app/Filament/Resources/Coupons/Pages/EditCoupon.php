<?php

namespace App\Filament\Resources\Coupons\Pages;

use App\Filament\Resources\Coupons\CouponResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Gate;

class EditCoupon extends EditRecord
{
    protected static string $resource = CouponResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();

        $data['code'] = mb_strtoupper(trim($data['code']));
        $data['updated_by'] = auth()->id();

        if (! Gate::allows('approve below-cost coupons')) {
            // Do not allow an ordinary editor to change approval state.
            $data['requires_below_cost_approval'] = $record->requires_below_cost_approval;
            $data['approved_by'] = $record->approved_by;
            $data['approved_at'] = $record->approved_at;
            $data['approval_reason'] = $record->approval_reason;
        } else {
            // Any material configuration edit invalidates prior approval.
            $data['approved_by'] = null;
            $data['approved_at'] = null;
            $data['approval_reason'] = null;
        }

        return $data;
    }
}
