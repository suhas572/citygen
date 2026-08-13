<?php

namespace App\Services\Reports;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportStatusHistory;
use Illuminate\Support\Collection;

final class ReportAgingService
{
    public function __construct(
        private readonly ReportConfidenceService $confidence,
    ) {}

    /**
     * @return array{expired: int, revalidation_flagged: int}
     */
    public function process(): array
    {
        return [
            'expired' => $this->expireReports(),
            'revalidation_flagged' => $this->flagRevalidationDue(),
        ];
    }

    private function expireReports(): int
    {
        $count = 0;

        $this->dueForExpiry()->each(function (Report $report) use (&$count): void {
            $this->transition(
                $report,
                ReportStatus::Expired,
                'Report expired after category lifetime.',
            );
            $this->confidence->recalculate($report->fresh(['category', 'media', 'verifications']));
            $count++;
        });

        return $count;
    }

    private function flagRevalidationDue(): int
    {
        $count = 0;

        $this->dueForRevalidation()->each(function (Report $report) use (&$count): void {
            $interval = $report->category?->verification_interval_hours;
            $nextDue = $interval ? now()->addHours($interval) : null;

            $previousStatus = $report->status;

            $report->update([
                'status' => ReportStatus::NeedsVerification,
                'verification_due_at' => $nextDue,
            ]);

            ReportStatusHistory::query()->create([
                'report_id' => $report->id,
                'from_status' => $previousStatus,
                'to_status' => ReportStatus::NeedsVerification,
                'actor_id' => null,
                'note' => 'Revalidation due based on category verification interval.',
            ]);

            $this->confidence->recalculate($report->fresh(['category', 'media', 'verifications']));
            $count++;
        });

        return $count;
    }

    /**
     * @return Collection<int, Report>
     */
    private function dueForExpiry(): Collection
    {
        return Report::query()
            ->with('category')
            ->whereNotIn('status', [
                ReportStatus::Expired,
                ReportStatus::Resolved,
            ])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Report>
     */
    private function dueForRevalidation(): Collection
    {
        return Report::query()
            ->with('category')
            ->whereIn('status', [
                ReportStatus::Reported,
                ReportStatus::CommunityVerified,
            ])
            ->whereNotNull('verification_due_at')
            ->where('verification_due_at', '<=', now())
            ->orderBy('id')
            ->get();
    }

    private function transition(Report $report, ReportStatus $nextStatus, string $note): void
    {
        $previousStatus = $report->status;

        if ($previousStatus === $nextStatus) {
            return;
        }

        $report->update(['status' => $nextStatus]);

        ReportStatusHistory::query()->create([
            'report_id' => $report->id,
            'from_status' => $previousStatus,
            'to_status' => $nextStatus,
            'actor_id' => null,
            'note' => $note,
        ]);
    }
}
