<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\Profile\ProfileService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function show(Request $request, ProfileService $profiles): JsonResponse
    {
        $user = $request->user();
        $profiles->ensureProfile($user);
        $user->load('profile');

        return ApiResponse::success(new UserResource($user));
    }

    public function update(UpdateProfileRequest $request, ProfileService $profiles): JsonResponse
    {
        $user = $profiles->updateProfile(
            $request->user(),
            $request->validated(),
        );

        return ApiResponse::success(new UserResource($user));
    }
}
