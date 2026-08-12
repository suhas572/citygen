<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdoptAreaMembershipResource;
use App\Http\Resources\AdoptAreaResource;
use App\Models\AdoptArea;
use App\Models\AdoptAreaMembership;
use App\Services\Adopt\AdoptAreaService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdoptAreaController extends Controller
{
    public function index(AdoptAreaService $adopt): JsonResponse
    {
        $areas = $adopt->listAvailable();

        return ApiResponse::success(AdoptAreaResource::collection($areas));
    }

    public function mine(AdoptAreaService $adopt): JsonResponse
    {
        return ApiResponse::success(
            AdoptAreaMembershipResource::collection($adopt->listForUser(request()->user())),
        );
    }

    public function adopt(Request $request, AdoptArea $adoptArea, AdoptAreaService $adopt): JsonResponse
    {
        $membership = $adopt->adopt($request->user(), $adoptArea);

        return ApiResponse::success(
            new AdoptAreaMembershipResource($membership),
            status: 201,
        );
    }

    public function checkIn(
        Request $request,
        AdoptAreaMembership $adoptAreaMembership,
        AdoptAreaService $adopt,
    ): JsonResponse {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $membership = $adopt->checkIn(
            $request->user(),
            $adoptAreaMembership,
            (float) $validated['latitude'],
            (float) $validated['longitude'],
        );

        return ApiResponse::success(new AdoptAreaMembershipResource($membership));
    }

    public function abandon(
        Request $request,
        AdoptAreaMembership $adoptAreaMembership,
        AdoptAreaService $adopt,
    ): JsonResponse {
        $membership = $adopt->abandon($request->user(), $adoptAreaMembership);

        return ApiResponse::success(new AdoptAreaMembershipResource($membership));
    }
}
