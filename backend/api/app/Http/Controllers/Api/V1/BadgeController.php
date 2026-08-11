<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Badges\BadgeService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index(Request $request, BadgeService $badges): JsonResponse
    {
        return ApiResponse::success(
            $badges->catalogForUser($request->user())->values(),
        );
    }
}
