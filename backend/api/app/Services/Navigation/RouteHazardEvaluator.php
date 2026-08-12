<?php

namespace App\Services\Navigation;

use App\Enums\ReportStatus;
use App\Enums\ReportVisibility;
use App\Models\Report;

final class RouteHazardEvaluator
{
    /**
     * @param  list<array{latitude: float, longitude: float}>  $polyline
     * @return array{
     *     hazard_count: int,
     *     hazards: list<array{
     *         report_uuid: string,
     *         severity: string,
     *         distance_meters: int,
     *         category_slug: string|null
     *     }>
     * }
     */
    public function evaluate(array $polyline): array
    {
        if (count($polyline) < 2) {
            return [
                'hazard_count' => 0,
                'hazards' => [],
            ];
        }

        $corridorMeters = (int) config('citygen.navigation.corridor_width_meters', 80);
        $minConfidence = (int) config('citygen.confidence.discovery_min', 20);
        $bounds = $this->boundsForPolyline($polyline, $corridorMeters);

        $reports = Report::query()
            ->with('category')
            ->where('visibility', ReportVisibility::Public)
            ->whereIn('status', [
                ReportStatus::Reported,
                ReportStatus::NeedsVerification,
                ReportStatus::CommunityVerified,
                ReportStatus::SentToDepartment,
                ReportStatus::InProgress,
            ])
            ->where('confidence', '>=', $minConfidence)
            ->whereDoesntHave('duplicateOf')
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->whereBetween('latitude', [$bounds['south'], $bounds['north']])
            ->whereBetween('longitude', [$bounds['west'], $bounds['east']])
            ->get();

        $hits = $reports
            ->filter(function (Report $report) use ($polyline, $corridorMeters): bool {
                return $this->distanceToPolylineMeters(
                    $report->latitude,
                    $report->longitude,
                    $polyline,
                ) <= $corridorMeters;
            })
            ->map(function (Report $report) use ($polyline): array {
                return [
                    'report_uuid' => $report->uuid,
                    'severity' => $report->severity?->value ?? 'medium',
                    'distance_meters' => (int) round($this->distanceToPolylineMeters(
                        $report->latitude,
                        $report->longitude,
                        $polyline,
                    )),
                    'category_slug' => $report->category?->slug,
                ];
            })
            ->values();

        return [
            'hazard_count' => $hits->count(),
            'hazards' => $hits->all(),
        ];
    }

    /**
     * @param  list<array{latitude: float, longitude: float}>  $polyline
     * @return array{north: float, south: float, east: float, west: float}
     */
    private function boundsForPolyline(array $polyline, int $corridorMeters): array
    {
        $latitudes = array_column($polyline, 'latitude');
        $longitudes = array_column($polyline, 'longitude');
        $centerLat = array_sum($latitudes) / count($latitudes);
        $padding = $corridorMeters / 111_320;
        $lngPadding = $corridorMeters / (111_320 * max(cos(deg2rad($centerLat)), 0.01));

        return [
            'north' => max($latitudes) + $padding,
            'south' => min($latitudes) - $padding,
            'east' => max($longitudes) + $lngPadding,
            'west' => min($longitudes) - $lngPadding,
        ];
    }

    /**
     * @param  list<array{latitude: float, longitude: float}>  $polyline
     */
    private function distanceToPolylineMeters(
        float $latitude,
        float $longitude,
        array $polyline,
    ): float {
        $minDistance = INF;

        for ($index = 0; $index < count($polyline) - 1; $index++) {
            $start = $polyline[$index];
            $end = $polyline[$index + 1];
            $distance = $this->distancePointToSegmentMeters(
                $latitude,
                $longitude,
                (float) $start['latitude'],
                (float) $start['longitude'],
                (float) $end['latitude'],
                (float) $end['longitude'],
            );
            $minDistance = min($minDistance, $distance);
        }

        return $minDistance;
    }

    private function distancePointToSegmentMeters(
        float $pointLat,
        float $pointLng,
        float $startLat,
        float $startLng,
        float $endLat,
        float $endLng,
    ): float {
        $dx = $endLng - $startLng;
        $dy = $endLat - $startLat;

        if ($dx === 0.0 && $dy === 0.0) {
            return $this->distanceMeters($pointLat, $pointLng, $startLat, $startLng);
        }

        $t = (($pointLng - $startLng) * $dx + ($pointLat - $startLat) * $dy)
            / ($dx * $dx + $dy * $dy);
        $t = max(0, min(1, $t));

        $projLat = $startLat + $t * $dy;
        $projLng = $startLng + $t * $dx;

        return $this->distanceMeters($pointLat, $pointLng, $projLat, $projLng);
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
