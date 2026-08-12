<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PollResource;
use App\Models\Poll;
use App\Models\PollOption;
use App\Services\Polls\PollService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PollController extends Controller
{
    public function active(Request $request, PollService $polls): JsonResponse
    {
        $items = $polls->listOpenForCitizen($request->user());

        return ApiResponse::success(PollResource::collection($items));
    }

    public function show(Request $request, Poll $poll, PollService $polls): JsonResponse
    {
        $hydrated = $polls->showForCitizen($request->user(), $poll);

        return ApiResponse::success(new PollResource($hydrated));
    }

    public function vote(Request $request, Poll $poll, PollService $polls): JsonResponse
    {
        $validated = $request->validate([
            'option_uuid' => ['required', 'uuid', 'exists:poll_options,uuid'],
        ]);

        $option = PollOption::query()
            ->where('uuid', $validated['option_uuid'])
            ->firstOrFail();

        $polls->castVote($request->user(), $poll, $option);

        $hydrated = $polls->showForCitizen($request->user(), $poll->fresh());

        return ApiResponse::success(new PollResource($hydrated));
    }
}
