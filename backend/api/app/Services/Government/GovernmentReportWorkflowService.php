<?php

namespace App\Services\Government;

use App\Enums\NotificationType;
use App\Enums\ReportAssignmentAction;
use App\Enums\ReportStatus;
use App\Models\Department;
use App\Models\GovOfficer;
use App\Models\Municipality;
use App\Models\OfficialUpdate;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportAssignmentHistory;
use App\Models\ReportStatusHistory;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Notifications\NotificationDispatcher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class GovernmentReportWorkflowService
{
    public function __construct(
        private readonly GovernmentStructureService $structure,
        private readonly AuditLogService $audit,
        private readonly NotificationDispatcher $notifications,
    ) {}

    public function sendToDepartment(
        User $actor,
        Report $report,
        ?Municipality $municipality = null,
        ?Department $department = null,
    ): ReportAssignment {
        if (! in_array($report->status, [
            ReportStatus::CommunityVerified,
            ReportStatus::Reported,
            ReportStatus::NeedsVerification,
        ], true)) {
            throw ValidationException::withMessages([
                'status' => ['Report cannot be sent to a department in its current status.'],
            ]);
        }

        $department ??= $this->structure->resolveDepartmentForCategory(
            $report->category,
            $municipality,
        );

        if ($department === null) {
            throw ValidationException::withMessages([
                'department' => ['No department is mapped for this report category.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $report, $department): ReportAssignment {
            $assignment = ReportAssignment::query()->updateOrCreate(
                ['report_id' => $report->id],
                [
                    'department_id' => $department->id,
                    'officer_id' => null,
                    'assigned_by_id' => $actor->id,
                    'status' => 'active',
                    'assigned_at' => now(),
                ],
            );

            $this->recordAssignmentHistory(
                $report,
                $department,
                null,
                ReportAssignmentAction::Assigned,
                $actor,
            );

            $this->transitionStatus(
                $report,
                $actor,
                ReportStatus::SentToDepartment,
                'Report sent to department.',
            );

            $this->audit->record(
                'report.sent_to_department',
                Report::class,
                (string) $report->id,
                after: ['department_id' => $department->id],
                actor: $actor,
            );

            $this->notifications->governmentUpdate(
                $report,
                'Sent to department',
                "Your report was forwarded to {$department->name}.",
            );

            return $assignment->load(['department', 'officer']);
        });
    }

    public function assignOfficer(
        User $actor,
        Report $report,
        GovOfficer $officer,
    ): ReportAssignment {
        $assignment = ReportAssignment::query()->where('report_id', $report->id)->first();

        if ($assignment === null) {
            throw ValidationException::withMessages([
                'assignment' => ['Report has not been assigned to a department yet.'],
            ]);
        }

        if ($officer->department_id !== $assignment->department_id) {
            throw ValidationException::withMessages([
                'officer' => ['Officer does not belong to the assigned department.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $report, $assignment, $officer): ReportAssignment {
            $assignment->update([
                'officer_id' => $officer->id,
                'assigned_by_id' => $actor->id,
                'assigned_at' => now(),
            ]);

            $this->recordAssignmentHistory(
                $report,
                $assignment->department,
                $officer,
                ReportAssignmentAction::OfficerAssigned,
                $actor,
            );

            $this->audit->record(
                'report.officer_assigned',
                Report::class,
                (string) $report->id,
                after: ['officer_id' => $officer->id],
                actor: $actor,
            );

            return $assignment->fresh(['department', 'officer.user']);
        });
    }

    public function markInProgress(User $actor, Report $report): Report
    {
        if ($report->status !== ReportStatus::SentToDepartment) {
            throw ValidationException::withMessages([
                'status' => ['Only department-assigned reports can be marked in progress.'],
            ]);
        }

        $this->transitionStatus($report, $actor, ReportStatus::InProgress, 'Work started on report.');

        $this->notifications->governmentUpdate(
            $report,
            'In progress',
            'Your report is being handled by the department.',
        );

        return $report->fresh();
    }

    public function resolve(User $actor, Report $report, ?string $notes = null): Report
    {
        if (! in_array($report->status, [
            ReportStatus::SentToDepartment,
            ReportStatus::InProgress,
            ReportStatus::CommunityVerified,
        ], true)) {
            throw ValidationException::withMessages([
                'status' => ['Report cannot be resolved in its current status.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $report, $notes): Report {
            $this->transitionStatus(
                $report,
                $actor,
                ReportStatus::Resolved,
                $notes ?? 'Report resolved by government.',
            );

            $report->update(['resolved_at' => now()]);

            $assignment = ReportAssignment::query()->where('report_id', $report->id)->first();
            if ($assignment !== null) {
                $assignment->update(['status' => 'completed']);
                $this->recordAssignmentHistory(
                    $report,
                    $assignment->department,
                    $assignment->officer,
                    ReportAssignmentAction::Completed,
                    $actor,
                    $notes,
                );
            }

            $this->audit->record(
                'report.resolved',
                Report::class,
                (string) $report->id,
                after: ['resolved_at' => $report->resolved_at?->toIso8601String()],
                actor: $actor,
            );

            $this->notifications->governmentUpdate(
                $report,
                'Resolved',
                'Your report has been resolved.',
            );

            return $report->fresh();
        });
    }

    public function reassignDepartment(
        User $actor,
        Report $report,
        Department $department,
        string $reason,
    ): ReportAssignment {
        $assignment = ReportAssignment::query()->where('report_id', $report->id)->first();

        return DB::transaction(function () use ($actor, $report, $department, $reason, $assignment): ReportAssignment {
            $updated = ReportAssignment::query()->updateOrCreate(
                ['report_id' => $report->id],
                [
                    'department_id' => $department->id,
                    'officer_id' => null,
                    'assigned_by_id' => $actor->id,
                    'status' => 'active',
                    'assigned_at' => now(),
                ],
            );

            $this->recordAssignmentHistory(
                $report,
                $department,
                null,
                ReportAssignmentAction::Reassigned,
                $actor,
                $reason,
            );

            if ($report->status !== ReportStatus::SentToDepartment) {
                $this->transitionStatus(
                    $report,
                    $actor,
                    ReportStatus::SentToDepartment,
                    'Report reassigned to another department.',
                );
            }

            $this->audit->record(
                'report.reassigned',
                Report::class,
                (string) $report->id,
                after: ['department_id' => $department->id, 'reason' => $reason],
                actor: $actor,
            );

            return $updated->load(['department', 'officer']);
        });
    }

    public function addOfficialUpdate(
        User $actor,
        Report $report,
        string $body,
        bool $isPublic = true,
    ): OfficialUpdate {
        $update = OfficialUpdate::query()->create([
            'report_id' => $report->id,
            'author_id' => $actor->id,
            'body' => trim($body),
            'is_public' => $isPublic,
        ]);

        if ($isPublic) {
            $this->notifications->governmentUpdate(
                $report,
                'Official update',
                trim($body),
            );
        }

        $this->audit->record(
            'report.official_update.created',
            OfficialUpdate::class,
            (string) $update->id,
            after: ['report_id' => $report->id, 'is_public' => $isPublic],
            actor: $actor,
        );

        return $update->load('author');
    }

    private function transitionStatus(
        Report $report,
        User $actor,
        ReportStatus $toStatus,
        ?string $note = null,
    ): void {
        $fromStatus = $report->status;

        if ($fromStatus === $toStatus) {
            return;
        }

        $report->update(['status' => $toStatus]);

        ReportStatusHistory::query()->create([
            'report_id' => $report->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'actor_id' => $actor->id,
            'note' => $note,
        ]);
    }

    private function recordAssignmentHistory(
        Report $report,
        ?Department $department,
        ?GovOfficer $officer,
        ReportAssignmentAction $action,
        User $actor,
        ?string $reason = null,
    ): void {
        ReportAssignmentHistory::query()->create([
            'report_id' => $report->id,
            'department_id' => $department?->id,
            'officer_id' => $officer?->id,
            'action' => $action,
            'actor_id' => $actor->id,
            'reason' => $reason,
        ]);
    }
}
