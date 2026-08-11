<?php

namespace App\Services\Reports;

use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\Report;

use App\Services\Reputation\ReputationService;

final class ReportConfidenceService
{
    public function __construct(
        private readonly ReputationService $reputation,
    ) {}

    public function recalculate(Report $report): int
    {
        $report->loadMissing(['category', 'media', 'verifications', 'reporter']);

        $score = $this->calculate($report);
        $report->update(['confidence' => $score]);

        return $score;
    }

    public function calculate(Report $report): int
    {
        $config = config('citygen.confidence');

        if (in_array($report->status, [ReportStatus::Expired, ReportStatus::Resolved], true)) {
            return 0;
        }

        $score = (int) $config['base'];

        if ($report->relationLoaded('media') && $report->media->isNotEmpty()) {
            $score += (int) $config['media_bonus'];
        }

        $stillThere = $report->verifications
            ->where('response', VerificationResponse::StillThere)
            ->count();
        $notThere = $report->verifications
            ->where('response', VerificationResponse::NotThere)
            ->count();

        $score += min(
            $stillThere * (int) $config['verification_bonus'],
            (int) $config['verification_cap'],
        );
        $score -= $notThere * (int) $config['not_there_penalty'];

        if ($report->status === ReportStatus::CommunityVerified) {
            $score += (int) $config['community_verified_bonus'];
        }

        if ($report->reporter !== null) {
            $score += $this->reputation->reporterConfidenceBonus($report->reporter);
        }

        $lifetimeHours = $report->category?->lifetime_hours;

        if ($lifetimeHours && $report->created_at !== null) {
            $ageHours = $report->created_at->diffInHours(now());
            $ageRatio = min(1, $ageHours / max($lifetimeHours, 1));
            $decay = (int) round($ageRatio * (int) $config['max_age_decay']);
            $score -= $decay;
        }

        return max(0, min(100, $score));
    }
}
