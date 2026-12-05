<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ParcelResource;
use App\Models\CourierShipment;
use App\Models\Order;
use App\Services\Delivery\ParcelTrackingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParcelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $parcels = CourierShipment::query()
            ->whereHas('order', fn ($query) => $query->where('user_id', $request->user()->getKey()))
            ->with(['order:id,order_number', 'courierProvider:id,name'])
            ->latest('id')
            ->paginate(15);

        return $this->response(
            success: true,
            message: 'Parcels retrieved successfully.',
            data: [
                'parcels' => ParcelResource::collection($parcels->getCollection())->resolve($request),
                'pagination' => [
                    'current_page' => $parcels->currentPage(),
                    'per_page' => $parcels->perPage(),
                    'total' => $parcels->total(),
                    'last_page' => $parcels->lastPage(),
                    'has_more_pages' => $parcels->hasMorePages(),
                ],
            ],
        );
    }

    public function show(Request $request, int $order, ParcelTrackingService $tracking): JsonResponse
    {
        $customerOrder = Order::query()
            ->where('user_id', $request->user()->getKey())
            ->with(['shipments.courierProvider'])
            ->findOrFail($order);

        return $this->trackingResponse($request, $customerOrder, $tracking);
    }

    public function trackGuest(Request $request, ParcelTrackingService $tracking): JsonResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30', 'required_without:email'],
            'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
        ]);

        $customerOrder = Order::query()
            ->where('order_number', $validated['order_number'])
            ->where(function (Builder $query) use ($validated): void {
                if (! empty($validated['phone'])) {
                    $query->where('customer_phone', trim($validated['phone']));
                }

                if (! empty($validated['email'])) {
                    $query->orWhere('customer_email', strtolower(trim($validated['email'])));
                }
            })
            ->with(['shipments.courierProvider'])
            ->firstOrFail();

        return $this->trackingResponse($request, $customerOrder, $tracking);
    }

    private function trackingResponse(
        Request $request,
        Order $customerOrder,
        ParcelTrackingService $tracking,
    ): JsonResponse {
        foreach ($customerOrder->shipments as $shipment) {
            $shipment->setRelation('order', $customerOrder);
            $tracking->refresh($shipment);
        }

        return $this->response(
            success: true,
            message: 'Parcel tracking retrieved successfully.',
            data: [
                'order_id' => $customerOrder->id,
                'order_number' => $customerOrder->order_number,
                'order_status' => $customerOrder->status,
                'parcels' => ParcelResource::collection($customerOrder->shipments)->resolve($request),
            ],
        );
    }
}
