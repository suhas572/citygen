<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Platform\ConfigDeliveryService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class ConfigController extends Controller
{
    public function show(ConfigDeliveryService $config): JsonResponse
    {
        return ApiResponse::success($config->publicConfig());
    }
}
