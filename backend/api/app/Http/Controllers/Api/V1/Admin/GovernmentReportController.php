<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfficialUpdateResource;
use App\Http\Resources\ReportAssignmentResource;
use App\Http\Resources\ReportResource;
use App\Models\Department;
use App\Models\GovOfficer;
use App\Models\Municipality;
use App\Models\Report;
use App\Services\Government\GovernmentReportWorkflowService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GovernmentReportController extends Controller
{
    public function sendToDepartment(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $municipality = null;
        if ($request->filled('municipality_uuid')) {
            $municipality = Municipality::query()
                ->where('uuid', $request->string('municipality_uuid'))
                ->first();
        }

        $department = null;
        if ($request->filled('department_uuid')) {
            $department = Department::query()
                ->where('uuid', $request->string('department_uuid'))
                ->firstOrFail();
        }

        $assignment = $workflow->sendToDepartment(
            $request->user(),
            $report,
            $municipality,
            $department,
        );

        return ApiResponse::success(new ReportAssignmentResource($assignment));
    }

    public function assignOfficer(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $validated = $request->validate([
            'officer_uuid' => ['required', 'uuid'],
        ]);

        $officer = GovOfficer::query()
            ->where('uuid', $validated['officer_uuid'])
            ->firstOrFail();

        $assignment = $workflow->assignOfficer($request->user(), $report, $officer);

        return ApiResponse::success(new ReportAssignmentResource($assignment));
    }

    public function markInProgress(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $updated = $workflow->markInProgress($request->user(), $report);

        return ApiResponse::success(new ReportResource($updated));
    }

    public function resolve(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $workflow->resolve(
            $request->user(),
            $report,
            $validated['notes'] ?? null,
        );

        return ApiResponse::success(new ReportResource($updated));
    }

    public function reassign(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $validated = $request->validate([
            'department_uuid' => ['required', 'uuid'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $department = Department::query()
            ->where('uuid', $validated['department_uuid'])
            ->firstOrFail();

        $assignment = $workflow->reassignDepartment(
            $request->user(),
            $report,
            $department,
            $validated['reason'],
        );

        return ApiResponse::success(new ReportAssignmentResource($assignment));
    }

    public function storeOfficialUpdate(
        Request $request,
        Report $report,
        GovernmentReportWorkflowService $workflow,
    ): JsonResponse {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $update = $workflow->addOfficialUpdate(
            $request->user(),
            $report,
            $validated['body'],
            (bool) ($validated['is_public'] ?? true),
        );

        return ApiResponse::success(new OfficialUpdateResource($update), status: 201);
    }
}
