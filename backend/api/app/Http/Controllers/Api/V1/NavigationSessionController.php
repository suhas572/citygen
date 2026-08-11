<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Navigation\EndNavigationSessionRequest;
use App\Http\Requests\Navigation\StartNavigationSessionRequest;
use App\Http\Resources\NavigationSessionResource;
use App\Models\NavigationSession;
use App\Http\Requests\Navigation\NavigationHazardsAheadRequest;
use App\Services\Navigation\NavigationHazardMonitor;
use App\Services\Navigation\NavigationSessionService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NavigationSessionController extends Controller
{
    public function store(
        StartNavigationSessionRequest $request,
        NavigationSessionService $sessions,
    ): JsonResponse {
        $session = $sessions->start($request->user(), $request->validated());

        return ApiResponse::success(new NavigationSessionResource($session), status: 201);
    }

    public function end(
        EndNavigationSessionRequest $request,
        NavigationSession $session,
        NavigationSessionService $sessions,
    ): JsonResponse {
        $ended = $sessions->end(
            $request->user(),
            $session,
            $request->validated('status'),
        );

        return ApiResponse::success(new NavigationSessionResource($ended));
    }

    public function active(Request $request): JsonResponse
    {
        $session = NavigationSession::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        if ($session === null) {
            return ApiResponse::success(null);
        }

        return ApiResponse::success(new NavigationSessionResource($session));
    }

    public function hazardsAhead(
        NavigationHazardsAheadRequest $request,
        NavigationHazardMonitor $monitor,
    ): JsonResponse {
        $hazards = $monitor->hazardsAhead(
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude'),
            $request->validated('polyline'),
        );

        return ApiResponse::success([
            'hazards' => $hazards,
            'count' => count($hazards),
        ]);
    }
}
