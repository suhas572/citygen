<?php

namespace App\Services\Navigation;

use App\Models\Report;

final class NavigationHazardMonitor
{
    /**
     * @param  list<array{latitude: float, longitude: float}>  $polyline
     * @return list<array{
     *     report_uuid: string,
     *     severity: string,
     *     distance_ahead_meters: int,
     *     category_slug: string|null
     * }>
     */
    public function hazardsAhead(
        float $latitude,
        float $longitude,
        array $polyline,
        ?int $lookaheadMeters = null,
    ): array {
        $lookaheadMeters ??= (int) config('citygen.navigation.hazard_lookahead_meters', 800);
        $evaluation = app(RouteHazardEvaluator::class)->evaluate($polyline);

        return collect($evaluation['hazards'])
            ->map(function (array $hazard) use ($latitude, $longitude, $lookaheadMeters): ?array {
                $report = Report::query()->where('uuid', $hazard['report_uuid'])->first();
                if ($report === null) {
                    return null;
                }

                $distanceAhead = $this->distanceMeters(
                    $latitude,
                    $longitude,
                    $report->latitude,
                    $report->longitude,
                );

                if ($distanceAhead > $lookaheadMeters) {
                    return null;
                }

                return [
                    'report_uuid' => $hazard['report_uuid'],
                    'severity' => $hazard['severity'],
                    'distance_ahead_meters' => (int) round($distanceAhead),
                    'category_slug' => $hazard['category_slug'],
                ];
            })
            ->filter()
            ->sortBy('distance_ahead_meters')
            ->values()
            ->all();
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
