<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\CreateReportCommentRequest;
use App\Http\Requests\Reports\UpdateReportCommentRequest;
use App\Http\Resources\ReportCommentResource;
use App\Models\Report;
use App\Models\ReportComment;
use App\Services\Reports\ReportCommentService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportCommentController extends Controller
{
    public function index(
        Request $request,
        Report $report,
        ReportCommentService $comments,
    ): JsonResponse {
        $items = $comments->listForReport($request->user(), $report);

        return ApiResponse::success(ReportCommentResource::collection($items));
    }

    public function store(
        CreateReportCommentRequest $request,
        Report $report,
        ReportCommentService $comments,
    ): JsonResponse {
        $comment = $comments->create(
            $request->user(),
            $report,
            $request->validated('body'),
        );

        return ApiResponse::success(
            new ReportCommentResource($comment),
            status: 201,
            meta: ['xp_awarded' => $comments->lastXpAwarded()],
        );
    }

    public function update(
        UpdateReportCommentRequest $request,
        ReportComment $comment,
        ReportCommentService $comments,
    ): JsonResponse {
        $updated = $comments->update(
            $request->user(),
            $comment,
            $request->validated('body'),
        );

        return ApiResponse::success(new ReportCommentResource($updated));
    }

    public function destroy(
        Request $request,
        ReportComment $comment,
        ReportCommentService $comments,
    ): JsonResponse {
        $comments->delete($request->user(), $comment);

        return ApiResponse::success(null, status: 204);
    }
}
