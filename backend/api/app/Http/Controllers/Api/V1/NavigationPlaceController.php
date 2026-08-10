<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Navigation\GeocodeRequest;
use App\Http\Requests\Navigation\SearchPlacesRequest;
use App\Http\Resources\PlaceSuggestionResource;
use App\Services\Navigation\NavigationPlaceService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class NavigationPlaceController extends Controller
{
    public function search(
        SearchPlacesRequest $request,
        NavigationPlaceService $places,
    ): JsonResponse {
        $results = $places->search($request->validated());

        return ApiResponse::success([
            'places' => PlaceSuggestionResource::collection($results),
        ]);
    }

    public function suggested(NavigationPlaceService $places): JsonResponse
    {
        return ApiResponse::success([
            'places' => PlaceSuggestionResource::collection($places->suggested()),
        ]);
    }

    public function geocode(
        GeocodeRequest $request,
        NavigationPlaceService $places,
    ): JsonResponse {
        $result = $places->geocode($request->validated());

        if ($result === null) {
            return ApiResponse::error(
                message: 'No matching place found.',
                code: 'place_not_found',
                status: Response::HTTP_NOT_FOUND,
            );
        }

        if (isset($result['place'])) {
            return ApiResponse::success([
                'place' => new PlaceSuggestionResource($result['place']),
            ]);
        }

        return ApiResponse::success($result);
    }
}
