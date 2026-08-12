<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SosEventResource;
use App\Services\Sos\SosService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SosController extends Controller
{
    public function config(SosService $sos): JsonResponse
    {
        $config = $sos->publicConfig();

        if ($config === null) {
            return ApiResponse::success(['enabled' => false]);
        }

        return ApiResponse::success(array_merge(['enabled' => true], $config));
    }

    public function store(Request $request, SosService $sos): JsonResponse
    {
        $validated = $request->validate([
            'sos_type' => ['required', 'string', 'in:medical,safety,fire,other'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_accuracy' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $event = $sos->createEvent($request->user(), $validated);

        return ApiResponse::success(new SosEventResource($event), status: 201);
    }

    public function mine(SosService $sos): JsonResponse
    {
        return ApiResponse::success(
            SosEventResource::collection($sos->listForUser(request()->user())),
        );
    }
}
