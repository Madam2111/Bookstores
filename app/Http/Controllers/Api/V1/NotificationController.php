<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $unreadOnly = $request->boolean('unread_only', false);
        $notifications = $this->notificationService->getUserNotifications(
            $request->user(),
            $unreadOnly
        );

        return response()->json($notifications);
    }

    public function markAsRead(Request $request, int $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $this->notificationService->markAsRead($notification);

        return response()->json([
            'message' => 'Notification marked as read',
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $count = $this->notificationService->markAllAsRead($request->user());

        return response()->json([
            'message' => "{$count} notifications marked as read",
        ]);
    }
}


