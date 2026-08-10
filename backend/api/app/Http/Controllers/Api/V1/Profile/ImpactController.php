<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Controller;
use App\Services\Profile\ProfileService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImpactController extends Controller
{
    public function __invoke(Request $request, ProfileService $profiles): JsonResponse
    {
        return ApiResponse::success(
            $profiles->impactSummary($request->user()),
        );
    }
}
