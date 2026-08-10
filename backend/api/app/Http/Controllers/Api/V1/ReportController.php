<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\CheckReportDuplicatesRequest;
use App\Http\Requests\Reports\CreateReportRequest;
use App\Http\Requests\Reports\NearbyReportsRequest;
use App\Http\Resources\MapReportResource;
use App\Http\Resources\ReportResource;
use App\Services\Reports\ReportService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(CreateReportRequest $request, ReportService $reports): JsonResponse
    {
        $report = $reports->create(
            $request->user(),
            $request->validated(),
        );

        return ApiResponse::success(new ReportResource($report), status: 201);
    }

    public function checkDuplicates(
        CheckReportDuplicatesRequest $request,
        ReportService $reports,
    ): JsonResponse {
        $candidates = $reports->findDuplicateCandidates(
            $request->validated('category_slug'),
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude'),
        );

        return ApiResponse::success([
            'has_duplicates' => $candidates->isNotEmpty(),
            'candidates' => ReportResource::collection($candidates),
        ]);
    }

    public function mine(Request $request): JsonResponse
    {
        $reports = $request->user()
            ->reports()
            ->with('category')
            ->latest()
            ->paginate(20);

        return ApiResponse::success(ReportResource::collection($reports));
    }

    public function nearby(
        NearbyReportsRequest $request,
        ReportService $reports,
    ): JsonResponse {
        $discovered = $reports->discoverNearby($request->validated());

        return ApiResponse::success(MapReportResource::collection($discovered));
    }
}
