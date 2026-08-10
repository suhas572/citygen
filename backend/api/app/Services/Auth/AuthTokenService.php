<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class AuthTokenService
{
    public function issueTokenResponse(
        User $user,
        string $deviceName = 'mobile',
        int $status = Response::HTTP_OK,
    ): JsonResponse {
        $user->tokens()->delete();

        $token = $user->createToken($deviceName)->plainTextToken;

        return ApiResponse::success(
            [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'uuid' => $user->uuid,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status->value,
                ],
            ],
            status: $status,
        );
    }
}
