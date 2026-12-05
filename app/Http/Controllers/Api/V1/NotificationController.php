<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\StoreActivityNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()->latest()->paginate($request->integer('per_page', 20));

        return $this->response(true, 'Notifications retrieved successfully.', 200, [
            'notifications' => $notifications->through(fn ($notification): array => [
                'id' => $notification->id,
                'title' => $notification->data['title'] ?? null,
                'body' => $notification->data['body'] ?? null,
                'data' => $notification->data['data'] ?? [],
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at,
            ]),
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return $this->response(true, 'Unread notification count retrieved successfully.', 200, [
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function read(Request $request, string $notification): JsonResponse
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $record->markAsRead();

        return $this->response(true, 'Notification marked as read.');
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return $this->response(true, 'Notifications marked as read.');
    }

    public function storeActivity(Request $request): JsonResponse
    {
        $activities = StoreActivityNotification::query()
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->latest('published_at')
            ->latest('id')
            ->paginate($request->integer('per_page', 20));

        return $this->response(true, 'Store activity notifications retrieved successfully.', 200, $activities);
    }
}
