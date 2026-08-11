<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notifications\RegisterDevicePushTokenRequest;
use App\Services\Notifications\DevicePushTokenService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class DevicePushTokenController extends Controller
{
    public function store(
        RegisterDevicePushTokenRequest $request,
        DevicePushTokenService $tokens,
    ): JsonResponse {
        $token = $tokens->register(
            $request->user(),
            $request->validated('token'),
            $request->validated('platform'),
        );

        return ApiResponse::success([
            'token' => $token->token,
            'platform' => $token->platform,
            'last_seen_at' => $token->last_seen_at?->toIso8601String(),
        ], status: 201);
    }
}
