<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Rewards\CivicCoinService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CivicCoinController extends Controller
{
    public function balance(Request $request, CivicCoinService $coins): JsonResponse
    {
        return ApiResponse::success([
            'balance' => $coins->balance($request->user()),
        ]);
    }
}
