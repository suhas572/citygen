<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdoptAreaResource;
use App\Models\AdoptArea;
use App\Models\Municipality;
use App\Services\Adopt\AdoptAreaService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdoptAreaAdminController extends Controller
{
    public function index(AdoptAreaService $adopt): JsonResponse
    {
        return ApiResponse::success(
            AdoptAreaResource::collection($adopt->listAllAreas()),
        );
    }

    public function store(Request $request, AdoptAreaService $adopt): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'center_latitude' => ['required', 'numeric', 'between:-90,90'],
            'center_longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['nullable', 'integer', 'min:50', 'max:5000'],
            'municipality_uuid' => ['nullable', 'uuid', 'exists:municipalities,uuid'],
            'max_adopters' => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['municipality_uuid'])) {
            $validated['municipality_id'] = Municipality::query()
                ->where('uuid', $validated['municipality_uuid'])
                ->value('id');
        }

        $area = $adopt->createArea($validated);

        return ApiResponse::success(new AdoptAreaResource($area), status: 201);
    }

    public function update(Request $request, AdoptArea $adoptArea, AdoptAreaService $adopt): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'center_latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'center_longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'radius_meters' => ['sometimes', 'integer', 'min:50', 'max:5000'],
            'max_adopters' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $area = $adopt->updateArea($adoptArea, $validated);

        return ApiResponse::success(new AdoptAreaResource($area));
    }
}
