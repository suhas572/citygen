<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Navigation\CalculateRoutesRequest;
use App\Http\Requests\Navigation\EvaluateRouteHazardsRequest;
use App\Http\Resources\RouteCandidateResource;
use App\Services\Navigation\NavigationRouteService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class NavigationRouteController extends Controller
{
    public function store(
        CalculateRoutesRequest $request,
        NavigationRouteService $routes,
    ): JsonResponse {
        $result = $routes->calculate($request->validated());

        return ApiResponse::success([
            'routes' => RouteCandidateResource::collection($result['routes']),
            'recommended_route_id' => $result['recommended_route_id'],
        ]);
    }

    public function evaluate(
        EvaluateRouteHazardsRequest $request,
        NavigationRouteService $routes,
    ): JsonResponse {
        $evaluation = $routes->evaluatePolyline($request->validated('polyline'));

        return ApiResponse::success($evaluation);
    }
}
