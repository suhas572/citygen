<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notifications\UpdateNotificationPreferencesRequest;
use App\Http\Resources\NotificationPreferenceResource;
use App\Services\Notifications\NotificationPreferenceService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationPreferenceController extends Controller
{
    public function show(
        Request $request,
        NotificationPreferenceService $preferences,
    ): JsonResponse {
        return ApiResponse::success(
            new NotificationPreferenceResource($preferences->forUser($request->user())),
        );
    }

    public function update(
        UpdateNotificationPreferencesRequest $request,
        NotificationPreferenceService $preferences,
    ): JsonResponse {
        $updated = $preferences->update(
            $request->user(),
            $request->validated(),
        );

        return ApiResponse::success(new NotificationPreferenceResource($updated));
    }
}
