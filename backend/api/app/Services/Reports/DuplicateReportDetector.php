<?php

namespace App\Services\Reports;

use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportDuplicate;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

final class DuplicateReportDetector
{
    public function __construct(
        private readonly AuditLogService $audit,
    ) {}

    /**
     * @return Collection<int, Report>
     */
    public function findCandidates(
        string $categorySlug,
        float $latitude,
        float $longitude,
    ): Collection {
        $category = ReportCategory::query()
            ->availableForClient()
            ->where('slug', $categorySlug)
            ->first();

        if ($category === null) {
            return collect();
        }

        $radiusMeters = (int) config('citygen.duplicates.radius_meters', 100);
        $lookbackHours = (int) config('citygen.duplicates.lookback_hours', 48);
        $since = now()->subHours($lookbackHours);

        $latDelta = $radiusMeters / 111_320;
        $lngDelta = $radiusMeters / (111_320 * max(cos(deg2rad($latitude)), 0.01));

        return Report::query()
            ->with('category')
            ->where('report_category_id', $category->id)
            ->where('created_at', '>=', $since)
            ->whereIn('status', [
                \App\Enums\ReportStatus::Reported,
                \App\Enums\ReportStatus::NeedsVerification,
                \App\Enums\ReportStatus::CommunityVerified,
            ])
            ->whereDoesntHave('duplicateOf')
            ->whereBetween('latitude', [$latitude - $latDelta, $latitude + $latDelta])
            ->whereBetween('longitude', [$longitude - $lngDelta, $longitude + $lngDelta])
            ->get()
            ->filter(function (Report $report) use ($latitude, $longitude, $radiusMeters): bool {
                return $this->distanceMeters(
                    $latitude,
                    $longitude,
                    $report->latitude,
                    $report->longitude,
                ) <= $radiusMeters;
            })
            ->values();
    }

    public function link(
        User $actor,
        Report $duplicate,
        Report $primary,
        string $source = 'citizen',
    ): ReportDuplicate {
        if ($duplicate->id === $primary->id) {
            throw ValidationException::withMessages([
                'primary_report_uuid' => ['A report cannot be linked to itself.'],
            ]);
        }

        if ($duplicate->report_category_id !== $primary->report_category_id) {
            throw ValidationException::withMessages([
                'primary_report_uuid' => ['Duplicate reports must share the same category.'],
            ]);
        }

        if ($duplicate->duplicateOf()->exists()) {
            throw ValidationException::withMessages([
                'report' => ['This report is already linked as a duplicate.'],
            ]);
        }

        if ($primary->duplicateOf()->exists()) {
            throw ValidationException::withMessages([
                'primary_report_uuid' => ['The selected report is itself a duplicate.'],
            ]);
        }

        return ReportDuplicate::query()->create([
            'primary_report_id' => $primary->id,
            'duplicate_report_id' => $duplicate->id,
            'linked_by_user_id' => $actor->id,
            'source' => $source,
        ]);
    }

    public function mergeAsAdmin(User $admin, Report $duplicate, Report $primary): ReportDuplicate
    {
        $link = $this->link($admin, $duplicate, $primary, 'admin');

        $this->audit->record(
            'report.duplicate.merged',
            Report::class,
            (string) $primary->id,
            before: ['duplicate_report_id' => $duplicate->id],
            after: ['duplicate_report_id' => $duplicate->id, 'source' => 'admin'],
            actor: $admin,
        );

        return $link;
    }

    private function distanceMeters(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2,
    ): float {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
