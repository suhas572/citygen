<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ModerationDecision;
use App\Http\Controllers\Controller;
use App\Http\Requests\Moderation\MergeDuplicateReportsRequest;
use App\Http\Requests\Moderation\ModerateContentRequest;
use App\Http\Resources\ModerationQueueItemResource;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportMedia;
use App\Services\Moderation\ModerationService;
use App\Services\Reports\DuplicateReportDetector;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class ModerationController extends Controller
{
    public function summary(ModerationService $moderation): JsonResponse
    {
        return ApiResponse::success($moderation->queueSummary());
    }

    public function mediaQueue(ModerationService $moderation): JsonResponse
    {
        return ApiResponse::success(
            ModerationQueueItemResource::collection($moderation->pendingMedia()),
        );
    }

    public function commentQueue(ModerationService $moderation): JsonResponse
    {
        return ApiResponse::success(
            ModerationQueueItemResource::collection($moderation->pendingComments()),
        );
    }

    public function moderateMedia(
        ModerateContentRequest $request,
        ReportMedia $media,
        ModerationService $moderation,
    ): JsonResponse {
        $updated = $moderation->moderateMedia(
            $request->user(),
            $media,
            ModerationDecision::from($request->validated('decision')),
            $request->validated('notes'),
        );

        return ApiResponse::success(new ModerationQueueItemResource($updated));
    }

    public function moderateComment(
        ModerateContentRequest $request,
        ReportComment $comment,
        ModerationService $moderation,
    ): JsonResponse {
        $updated = $moderation->moderateComment(
            $request->user(),
            $comment,
            ModerationDecision::from($request->validated('decision')),
            $request->validated('notes'),
        );

        return ApiResponse::success(new ModerationQueueItemResource($updated));
    }

    public function mergeDuplicates(
        MergeDuplicateReportsRequest $request,
        DuplicateReportDetector $detector,
    ): JsonResponse {
        $primary = Report::query()
            ->where('uuid', $request->validated('primary_report_uuid'))
            ->firstOrFail();
        $duplicate = Report::query()
            ->where('uuid', $request->validated('duplicate_report_uuid'))
            ->firstOrFail();

        $link = $detector->mergeAsAdmin($request->user(), $duplicate, $primary);

        return ApiResponse::success([
            'primary_report_uuid' => $primary->uuid,
            'duplicate_report_uuid' => $duplicate->uuid,
            'source' => $link->source,
            'linked_at' => $link->created_at?->toIso8601String(),
        ], status: 201);
    }
}
