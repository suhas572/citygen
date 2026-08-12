<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\Ai\AiAssistService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAdminController extends Controller
{
    public function moderationHint(Request $request, AiAssistService $ai): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'target_type' => ['nullable', 'string', 'in:comment,media,report'],
        ]);

        return ApiResponse::success(
            $ai->moderationHint(
                $validated['content'],
                $validated['target_type'] ?? 'comment',
            ),
        );
    }
}
