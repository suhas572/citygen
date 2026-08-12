<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PollOptionResource;
use App\Http\Resources\PollResource;
use App\Models\Poll;
use App\Services\Polls\PollService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PollAdminController extends Controller
{
    public function index(PollService $polls): JsonResponse
    {
        return ApiResponse::success(
            PollResource::collection($polls->listAll()),
        );
    }

    public function store(Request $request, PollService $polls): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:draft,active,closed'],
            'municipality_uuid' => ['nullable', 'uuid', 'exists:municipalities,uuid'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date'],
            'options' => ['nullable', 'array', 'min:2'],
            'options.*' => ['required', 'string', 'max:120'],
        ]);

        $validated['municipality_id'] = $polls->resolveMunicipalityId(
            $validated['municipality_uuid'] ?? null,
        );

        $poll = $polls->createPoll($validated);

        foreach ($validated['options'] ?? [] as $index => $label) {
            $polls->addOption($poll, $label, $index);
        }

        $poll->load(['options' => fn ($query) => $query->orderBy('sort_order')]);

        return ApiResponse::success(new PollResource($poll), status: 201);
    }

    public function update(Request $request, Poll $poll, PollService $polls): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['sometimes', 'string', 'in:draft,active,closed'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date'],
        ]);

        $updated = $polls->updatePoll($poll, $validated);
        $updated->load(['options' => fn ($query) => $query->orderBy('sort_order')]);

        return ApiResponse::success(new PollResource($updated));
    }

    public function storeOption(Request $request, Poll $poll, PollService $polls): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $option = $polls->addOption(
            $poll,
            $validated['label'],
            (int) ($validated['sort_order'] ?? 0),
        );

        return ApiResponse::success(new PollOptionResource($option), status: 201);
    }

    public function close(Poll $poll, PollService $polls): JsonResponse
    {
        $closed = $polls->closePoll($poll);
        $closed->load(['options' => fn ($query) => $query->orderBy('sort_order')]);

        return ApiResponse::success(new PollResource($closed));
    }
}
