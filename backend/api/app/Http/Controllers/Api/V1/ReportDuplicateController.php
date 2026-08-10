<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\LinkReportDuplicateRequest;
use App\Models\Report;
use App\Services\Reports\DuplicateReportDetector;
use App\Services\Reports\ReportService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportDuplicateController extends Controller
{
    public function store(
        LinkReportDuplicateRequest $request,
        Report $report,
        ReportService $reports,
        DuplicateReportDetector $detector,
    ): JsonResponse {
        $reports->findVisibleReport($request->user(), $report);

        abort_unless($report->reporter_id === $request->user()->id, 403);

        $primary = Report::query()->where('uuid', $request->validated('primary_report_uuid'))->firstOrFail();

        $link = $detector->link($request->user(), $report, $primary);

        return ApiResponse::success([
            'primary_report_uuid' => $primary->uuid,
            'duplicate_report_uuid' => $report->uuid,
            'linked_at' => $link->created_at?->toIso8601String(),
        ], status: 201);
    }
}
