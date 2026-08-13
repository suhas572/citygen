<?php

namespace App\Services\Government;

use App\Enums\ReportStatus;
use App\Models\Department;
use App\Models\Municipality;
use App\Models\Report;
use App\Models\ReportAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class TransparencyService
{
    /**
     * @return array<string, mixed>
     */
    public function publicSummary(?Municipality $municipality = null): array
    {
        $baseQuery = $this->scopedReportsQuery($municipality);

        $statusCounts = (clone $baseQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $openStatuses = [
            ReportStatus::Reported->value,
            ReportStatus::NeedsVerification->value,
            ReportStatus::CommunityVerified->value,
            ReportStatus::SentToDepartment->value,
            ReportStatus::InProgress->value,
        ];

        $openCount = $statusCounts
            ->only($openStatuses)
            ->sum();

        $resolvedCount = (int) ($statusCounts[ReportStatus::Resolved->value] ?? 0);
        $expiredCount = (int) ($statusCounts[ReportStatus::Expired->value] ?? 0);
        $totalCount = $statusCounts->sum();

        return [
            'scope' => $municipality !== null ? [
                'municipality_uuid' => $municipality->uuid,
                'municipality_slug' => $municipality->slug,
                'municipality_name' => $municipality->name,
            ] : null,
            'reports' => [
                'total' => $totalCount,
                'open' => $openCount,
                'resolved' => $resolvedCount,
                'expired' => $expiredCount,
            ],
            'by_category' => $this->categoryBreakdown($municipality),
            'resolution' => $this->resolutionMetrics($municipality),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function adminDashboard(?Municipality $municipality = null): array
    {
        $summary = $this->publicSummary($municipality);

        return array_merge($summary, [
            'by_department' => $this->departmentBreakdown($municipality),
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function categoryBreakdown(?Municipality $municipality): array
    {
        $rows = $this->scopedReportsQuery($municipality)
            ->join('report_categories', 'reports.report_category_id', '=', 'report_categories.id')
            ->select(
                'report_categories.slug',
                'report_categories.name',
                'reports.status',
                DB::raw('count(*) as total'),
            )
            ->groupBy('report_categories.slug', 'report_categories.name', 'reports.status')
            ->get();

        return $rows
            ->groupBy('slug')
            ->map(function (Collection $group, string $slug): array {
                $first = $group->first();

                return [
                    'slug' => $slug,
                    'name' => $first->name,
                    'open' => $group->whereIn('status', [
                        ReportStatus::Reported->value,
                        ReportStatus::NeedsVerification->value,
                        ReportStatus::CommunityVerified->value,
                        ReportStatus::SentToDepartment->value,
                        ReportStatus::InProgress->value,
                    ])->sum('total'),
                    'resolved' => (int) $group
                        ->where('status', ReportStatus::Resolved->value)
                        ->sum('total'),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function departmentBreakdown(?Municipality $municipality): array
    {
        $query = ReportAssignment::query()
            ->join('reports', 'report_assignments.report_id', '=', 'reports.id')
            ->join('departments', 'report_assignments.department_id', '=', 'departments.id')
            ->select(
                'departments.uuid',
                'departments.slug',
                'departments.name',
                'reports.status',
                DB::raw('count(*) as total'),
            );

        if ($municipality !== null) {
            $query->where('departments.municipality_id', $municipality->id);
        }

        $rows = $query
            ->groupBy('departments.uuid', 'departments.slug', 'departments.name', 'reports.status')
            ->get();

        return $rows
            ->groupBy('slug')
            ->map(function (Collection $group, string $slug): array {
                $first = $group->first();

                return [
                    'uuid' => $first->uuid,
                    'slug' => $slug,
                    'name' => $first->name,
                    'assigned' => $group->sum('total'),
                    'resolved' => (int) $group
                        ->where('status', ReportStatus::Resolved->value)
                        ->sum('total'),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function resolutionMetrics(?Municipality $municipality): array
    {
        $resolvedQuery = $this->scopedReportsQuery($municipality)
            ->where('status', ReportStatus::Resolved)
            ->whereNotNull('resolved_at');

        $averageHours = (clone $resolvedQuery)
            ->selectRaw('avg((julianday(resolved_at) - julianday(created_at)) * 24) as avg_hours')
            ->value('avg_hours');

        $resolvedLast30Days = (clone $resolvedQuery)
            ->where('resolved_at', '>=', now()->subDays(30))
            ->count();

        return [
            'average_hours' => $averageHours !== null ? round((float) $averageHours, 1) : null,
            'resolved_last_30_days' => $resolvedLast30Days,
        ];
    }

    /**
     * @return Builder<Report>
     */
    private function scopedReportsQuery(?Municipality $municipality)
    {
        $query = Report::query();

        if ($municipality !== null) {
            // Approximate municipality scope via department assignments for MVP.
            $departmentIds = Department::query()
                ->where('municipality_id', $municipality->id)
                ->pluck('id');

            $query->whereHas('assignment', fn ($assignment) => $assignment
                ->whereIn('department_id', $departmentIds));
        }

        return $query;
    }
}
