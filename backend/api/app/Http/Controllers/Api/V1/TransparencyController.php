<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Municipality;
use App\Services\Government\TransparencyService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransparencyController extends Controller
{
    public function summary(Request $request, TransparencyService $transparency): JsonResponse
    {
        $municipality = null;
        if ($request->filled('municipality_uuid')) {
            $municipality = Municipality::query()
                ->where('uuid', $request->string('municipality_uuid'))
                ->firstOrFail();
        }

        return ApiResponse::success($transparency->publicSummary($municipality));
    }
}
