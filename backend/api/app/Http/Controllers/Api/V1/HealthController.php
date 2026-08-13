<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Platform\PlatformHealthService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function show(PlatformHealthService $health): JsonResponse
    {
        $snapshot = $health->snapshot();
        $status = $snapshot['status'] === 'ok' ? 200 : 503;

        return ApiResponse::success($snapshot, status: $status);
    }
}
