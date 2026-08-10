<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function show(): JsonResponse
    {
        return ApiResponse::success([
            'status' => 'ok',
            'service' => 'citygen-api',
            'version' => 'v1',
            'environment' => app()->environment(),
        ]);
    }
}
