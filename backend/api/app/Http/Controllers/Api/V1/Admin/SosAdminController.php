<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SosEventResource;
use App\Models\SosEvent;
use App\Services\Sos\SosService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SosAdminController extends Controller
{
    public function active(SosService $sos): JsonResponse
    {
        return ApiResponse::success(
            SosEventResource::collection($sos->listActive()),
        );
    }

    public function acknowledge(Request $request, SosEvent $sosEvent, SosService $sos): JsonResponse
    {
        $updated = $sos->acknowledge($request->user(), $sosEvent);

        return ApiResponse::success(new SosEventResource($updated));
    }

    public function close(Request $request, SosEvent $sosEvent, SosService $sos): JsonResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $updated = $sos->close($request->user(), $sosEvent, $validated['notes'] ?? null);

        return ApiResponse::success(new SosEventResource($updated));
    }
}
