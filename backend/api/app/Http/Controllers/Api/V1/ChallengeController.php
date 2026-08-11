<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Challenges\ChallengeService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChallengeController extends Controller
{
    public function active(Request $request, ChallengeService $challenges): JsonResponse
    {
        return ApiResponse::success(
            $challenges->activeForUser($request->user())->values(),
        );
    }
}
