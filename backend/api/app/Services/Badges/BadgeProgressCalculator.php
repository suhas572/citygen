<?php

namespace App\Services\Badges;

use App\Enums\BadgeCriteriaType;
use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\Badge;
use App\Models\ReportVerification;
use App\Models\User;
use App\Services\Rewards\XpService;

final class BadgeProgressCalculator
{
    public function __construct(
        private readonly XpService $xp,
    ) {}

    public function progressFor(User $user, Badge $badge): int
    {
        return match ($badge->criteria_type) {
            BadgeCriteriaType::ReportsCount => $user->reports()->count(),
            BadgeCriteriaType::VerificationsCount => ReportVerification::query()
                ->where('verifier_id', $user->id)
                ->count(),
            BadgeCriteriaType::ConfirmationsReceived => (int) ReportVerification::query()
                ->where('response', VerificationResponse::StillThere)
                ->whereHas('report', fn ($query) => $query->where('reporter_id', $user->id))
                ->count(),
            BadgeCriteriaType::ResolvedReports => $user->reports()
                ->where('status', ReportStatus::Resolved)
                ->count(),
            BadgeCriteriaType::LevelNumber => $this->xp->levelSummary($user)['number'],
        };
    }

    public function isEligible(User $user, Badge $badge): bool
    {
        return $this->progressFor($user, $badge) >= $badge->criteria_value;
    }
}
