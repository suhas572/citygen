<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\LeaderboardPeriod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Leaderboards\LeaderboardRequest;
use App\Services\Leaderboards\LeaderboardService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class LeaderboardController extends Controller
{
    public function index(
        LeaderboardRequest $request,
        LeaderboardService $leaderboards,
    ): JsonResponse {
        $period = LeaderboardPeriod::tryFrom((string) $request->validated('period', 'week'))
            ?? LeaderboardPeriod::Week;

        return ApiResponse::success(
            $leaderboards->board($request->user(), $period),
        );
    }
}
