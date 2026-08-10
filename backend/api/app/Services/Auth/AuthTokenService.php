<?php

namespace App\Services\Auth;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\Profile\ProfileService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class AuthTokenService
{
    public function __construct(private readonly ProfileService $profiles) {}

    public function issueTokenResponse(
        User $user,
        string $deviceName = 'mobile',
        int $status = Response::HTTP_OK,
    ): JsonResponse {
        $user->tokens()->delete();

        $token = $user->createToken($deviceName)->plainTextToken;
        $this->profiles->ensureProfile($user);
        $user->load('profile');

        return ApiResponse::success(
            [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => new UserResource($user),
            ],
            status: $status,
        );
    }
}
