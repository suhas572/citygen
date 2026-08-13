<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ContentFlagReason;
use App\Enums\ContentFlagTargetType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Moderation\StoreContentFlagRequest;
use App\Http\Resources\ContentFlagResource;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportMedia;
use App\Services\Moderation\ModerationService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class ContentFlagController extends Controller
{
    public function store(
        StoreContentFlagRequest $request,
        ModerationService $moderation,
    ): JsonResponse {
        $targetType = ContentFlagTargetType::from($request->validated('target_type'));
        $targetUuid = $request->validated('target_uuid');

        $targetId = match ($targetType) {
            ContentFlagTargetType::ReportComment => ReportComment::query()
                ->where('uuid', $targetUuid)
                ->value('id'),
            ContentFlagTargetType::ReportMedia => ReportMedia::query()
                ->where('uuid', $targetUuid)
                ->value('id'),
            ContentFlagTargetType::Report => Report::query()
                ->where('uuid', $targetUuid)
                ->value('id'),
        };

        abort_if($targetId === null, 404);

        $flag = $moderation->flagTarget(
            $request->user(),
            $targetType,
            (int) $targetId,
            ContentFlagReason::from($request->validated('reason')),
            $request->validated('details'),
        );

        return ApiResponse::success(new ContentFlagResource($flag), status: 201);
    }
}
