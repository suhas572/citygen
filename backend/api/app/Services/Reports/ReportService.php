<?php

namespace App\Services\Reports;

use App\Enums\ReportSource;
use App\Enums\ReportStatus;
use App\Enums\ReportVisibility;
use App\Enums\VerificationResponse;
use App\Enums\XpAction;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportStatusHistory;
use App\Models\User;
use App\Services\Badges\BadgeService;
use App\Services\Challenges\ChallengeService;
use App\Services\Reputation\ReputationService;
use App\Services\Rewards\XpService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ReportService
{
    private int $lastXpAwarded = 0;

    public function __construct(
        private readonly ReportConfidenceService $confidence,
        private readonly DuplicateReportDetector $duplicates,
        private readonly XpService $xp,
        private readonly ReputationService $reputation,
        private readonly BadgeService $badges,
        private readonly ChallengeService $challenges,
    ) {}

    public function lastXpAwarded(): int
    {
        return $this->lastXpAwarded;
    }

    /**
     * @param  array{
     *     category_slug: string,
     *     severity: string,
     *     latitude: float,
     *     longitude: float,
     *     location_accuracy?: float|null,
     *     description?: string|null,
     *     media_attached?: bool
     * }  $payload
     */
    public function create(User $reporter, array $payload): Report
    {
        $category = $this->resolveCategory($payload['category_slug']);
        $this->validateSeverity($category, $payload['severity']);
        $this->validateMediaRequirement($category, (bool) ($payload['media_attached'] ?? false));

        return DB::transaction(function () use ($reporter, $payload, $category): Report {
            $now = now();

            $report = Report::query()->create([
                'reporter_id' => $reporter->id,
                'report_category_id' => $category->id,
                'source' => ReportSource::CitizenApp,
                'status' => ReportStatus::Reported,
                'visibility' => ReportVisibility::Public,
                'severity' => $payload['severity'],
                'description' => $payload['description'] ?? null,
                'latitude' => $payload['latitude'],
                'longitude' => $payload['longitude'],
                'location_accuracy' => $payload['location_accuracy'] ?? null,
                'navigation_impact' => $category->navigation_impact,
                'verification_due_at' => $category->verification_interval_hours
                    ? $now->copy()->addHours($category->verification_interval_hours)
                    : null,
                'expires_at' => $category->lifetime_hours
                    ? $now->copy()->addHours($category->lifetime_hours)
                    : null,
            ]);

            ReportStatusHistory::query()->create([
                'report_id' => $report->id,
                'from_status' => null,
                'to_status' => ReportStatus::Reported,
                'actor_id' => $reporter->id,
                'note' => 'Report submitted by citizen.',
            ]);

            $this->confidence->recalculate($report);

            if (! empty($payload['linked_primary_uuid'])) {
                $primary = Report::query()
                    ->where('uuid', $payload['linked_primary_uuid'])
                    ->firstOrFail();
                $this->duplicates->link($reporter, $report, $primary);
            }

            $entry = $this->xp->award(
                $reporter,
                XpAction::ReportCreated,
                'report',
                $report->id,
                "report_created:{$report->id}",
            );
            $this->lastXpAwarded = $entry?->amount ?? 0;
            $this->reputation->recalculate($reporter);
            $this->badges->evaluateAndAward($reporter);
            $this->challenges->recordReport($reporter);

            return $report->fresh(['category', 'reporter', 'media']);
        });
    }

    /**
     * @return Collection<int, Report>
     */
    public function discoverNearby(array $query): Collection
    {
        $latitude = (float) $query['latitude'];
        $longitude = (float) $query['longitude'];
        $radiusMeters = (int) ($query['radius_meters']
            ?? config('citygen.discovery.default_radius_meters'));
        $maxResults = (int) config('citygen.discovery.max_results');

        $bounds = $this->resolveDiscoveryBounds($query, $latitude, $longitude, $radiusMeters);

        $builder = Report::query()
            ->with('category')
            ->withCount([
                'verifications as confirmations_count' => fn ($query) => $query
                    ->where('response', VerificationResponse::StillThere->value),
            ])
            ->where('visibility', ReportVisibility::Public)
            ->whereIn('status', [
                ReportStatus::Reported,
                ReportStatus::NeedsVerification,
                ReportStatus::CommunityVerified,
                ReportStatus::SentToDepartment,
                ReportStatus::InProgress,
            ])
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->where('confidence', '>=', (int) config('citygen.confidence.discovery_min', 20))
            ->whereDoesntHave('duplicateOf')
            ->whereBetween('latitude', [$bounds['south'], $bounds['north']])
            ->whereBetween('longitude', [$bounds['west'], $bounds['east']]);

        if (! empty($query['category_slugs'])) {
            $builder->whereHas('category', function ($categoryQuery) use ($query): void {
                $categoryQuery->whereIn('slug', $query['category_slugs']);
            });
        }

        if (! empty($query['severities'])) {
            $builder->whereIn('severity', $query['severities']);
        }

        $multiplier = (int) config('citygen.performance.discovery_query_cap_multiplier', 5);
        $queryCap = max($maxResults, $maxResults * $multiplier);

        return $builder
            ->limit($queryCap)
            ->get()
            ->map(function (Report $report) use ($latitude, $longitude): Report {
                $report->distance_meters = $this->distanceMeters(
                    $latitude,
                    $longitude,
                    $report->latitude,
                    $report->longitude,
                );

                return $report;
            })
            ->filter(fn (Report $report): bool => $report->distance_meters <= $radiusMeters)
            ->sortBy('distance_meters')
            ->take($maxResults)
            ->values();
    }

    public function findVisibleReport(User $viewer, Report $report): Report
    {
        $visible = $report->visibility === ReportVisibility::Public
            || $report->reporter_id === $viewer->id;

        abort_unless($visible, 404);

        return $report;
    }

    /**
     * @return Collection<int, Report>
     */
    public function findDuplicateCandidates(
        string $categorySlug,
        float $latitude,
        float $longitude,
    ): Collection {
        return $this->duplicates->findCandidates($categorySlug, $latitude, $longitude);
    }

    private function resolveCategory(string $slug): ReportCategory
    {
        $category = ReportCategory::query()
            ->availableForClient()
            ->where('slug', $slug)
            ->first();

        if ($category === null) {
            throw ValidationException::withMessages([
                'category_slug' => ['The selected category is not available.'],
            ]);
        }

        return $category;
    }

    private function validateSeverity(ReportCategory $category, string $severity): void
    {
        $allowed = $category->allowed_severities ?? [];

        if (! in_array($severity, $allowed, true)) {
            throw ValidationException::withMessages([
                'severity' => ['The selected severity is not allowed for this category.'],
            ]);
        }
    }

    private function validateMediaRequirement(ReportCategory $category, bool $mediaAttached): void
    {
        if ($category->requires_media && ! $mediaAttached) {
            throw ValidationException::withMessages([
                'media_attached' => ['A photo is required for this category.'],
            ]);
        }
    }

    /**
     * @param  array{
     *     north?: float,
     *     south?: float,
     *     east?: float,
     *     west?: float
     * }  $query
     * @return array{north: float, south: float, east: float, west: float}
     */
    private function resolveDiscoveryBounds(
        array $query,
        float $latitude,
        float $longitude,
        int $radiusMeters,
    ): array {
        if (
            isset($query['north'], $query['south'], $query['east'], $query['west'])
        ) {
            return [
                'north' => (float) $query['north'],
                'south' => (float) $query['south'],
                'east' => (float) $query['east'],
                'west' => (float) $query['west'],
            ];
        }

        $latDelta = $radiusMeters / 111_320;
        $lngDelta = $radiusMeters / (111_320 * max(cos(deg2rad($latitude)), 0.01));

        return [
            'north' => $latitude + $latDelta,
            'south' => $latitude - $latDelta,
            'east' => $longitude + $lngDelta,
            'west' => $longitude - $lngDelta,
        ];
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
