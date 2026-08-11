<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\SubmitReportVerificationRequest;
use App\Http\Resources\ReportResource;
use App\Http\Resources\ReportVerificationResource;
use App\Models\Report;
use App\Services\Reports\ReportVerificationService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class ReportVerificationController extends Controller
{
    public function store(
        SubmitReportVerificationRequest $request,
        Report $report,
        ReportVerificationService $verifications,
    ): JsonResponse {
        $verification = $verifications->submit(
            $request->user(),
            $report,
            $request->validated(),
        );

        $report->refresh()->load(['category', 'reporter.profile']);

        return ApiResponse::success([
            'verification' => new ReportVerificationResource($verification),
            'report' => new ReportResource($report),
            'confirmations' => $verifications->confirmationCount($report),
        ], status: 201, meta: ['xp_awarded' => $verifications->lastXpAwarded()]);
    }
}
