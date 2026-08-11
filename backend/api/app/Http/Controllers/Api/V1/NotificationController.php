<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notifications\MarkNotificationsReadRequest;
use App\Http\Resources\NotificationResource;
use App\Services\Notifications\NotificationService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request, NotificationService $notifications): JsonResponse
    {
        $items = $notifications->list(
            $request->user(),
            $request->boolean('unread'),
        );

        return ApiResponse::success(NotificationResource::collection($items));
    }

    public function markRead(
        MarkNotificationsReadRequest $request,
        NotificationService $notifications,
    ): JsonResponse {
        $uuids = $request->validated('uuids');
        $markAll = $request->boolean('all');

        $updated = $notifications->markRead(
            $request->user(),
            $markAll ? null : $uuids,
        );

        return ApiResponse::success([
            'updated' => $updated,
            'unread_count' => $notifications->unreadCount($request->user()),
        ]);
    }
}
