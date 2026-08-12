<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\MediaModerationState;
use App\Enums\MediaProcessingState;
use App\Enums\VerificationResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\CheckReportDuplicatesRequest;
use App\Http\Requests\Reports\CreateReportRequest;
use App\Http\Requests\Reports\NearbyReportsRequest;
use App\Http\Resources\MapReportResource;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Services\Ai\AiAssistService;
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

        return ApiResponse::success(
            new ReportResource($report),
            status: 201,
            meta: ['xp_awarded' => $reports->lastXpAwarded()],
        );
    }

    public function checkDuplicates(
        CheckReportDuplicatesRequest $request,
        ReportService $reports,
        AiAssistService $ai,
    ): JsonResponse {
        $categorySlug = $request->validated('category_slug');
        $latitude = (float) $request->validated('latitude');
        $longitude = (float) $request->validated('longitude');
        $description = $request->validated('description');

        $candidates = $reports->findDuplicateCandidates(
            $categorySlug,
            $latitude,
            $longitude,
        );

        $payload = [
            'has_duplicates' => $candidates->isNotEmpty(),
            'candidates' => ReportResource::collection($candidates),
        ];

        if ($ai->isEnabled()) {
            $analysis = $ai->duplicateAnalysis(
                $categorySlug,
                $latitude,
                $longitude,
                $description,
            );
            $payload['ai_duplicate_risk'] = $analysis['ai_duplicate_risk'];
            $payload['ai_candidates'] = $analysis['candidates'];
        }

        return ApiResponse::success($payload);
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

    public function show(
        Request $request,
        Report $report,
        ReportService $reports,
    ): JsonResponse {
        $reports->findVisibleReport($request->user(), $report);

        $report->load([
            'category',
            'reporter.profile',
            'assignment.department',
            'officialUpdates' => fn ($query) => $query
                ->where('is_public', true)
                ->with('author')
                ->latest(),
            'comments' => fn ($query) => $query
                ->with(['author.profile'])
                ->whereNull('parent_id')
                ->whereNotIn('moderation_state', [
                    MediaModerationState::Rejected,
                    MediaModerationState::Flagged,
                ])
                ->oldest(),
            'media' => fn ($query) => $query
                ->where('processing_state', MediaProcessingState::Ready)
                ->whereNotIn('moderation_state', [
                    MediaModerationState::Rejected,
                    MediaModerationState::Flagged,
                ])
                ->latest(),
        ]);

        $report->loadCount([
            'verifications as confirmations_count' => fn ($query) => $query
                ->where('response', VerificationResponse::StillThere->value),
        ]);

        $report->media->each->setRelation('report', $report);

        return ApiResponse::success(new ReportResource($report));
    }
}
