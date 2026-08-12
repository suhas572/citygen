<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Ai\AiAssistService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function suggestCategory(Request $request, AiAssistService $ai): JsonResponse
    {
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:500'],
        ]);

        $suggestion = $ai->suggestCategory($validated['description']);

        return ApiResponse::success([
            'suggestion' => $suggestion,
        ]);
    }

    public function duplicateAnalysis(Request $request, AiAssistService $ai): JsonResponse
    {
        $validated = $request->validate([
            'category_slug' => ['required', 'string', 'exists:report_categories,slug'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        return ApiResponse::success(
            $ai->duplicateAnalysis(
                $validated['category_slug'],
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                $validated['description'] ?? null,
            ),
        );
    }
}
