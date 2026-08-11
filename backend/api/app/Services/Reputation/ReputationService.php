<?php

namespace App\Services\Reputation;

use App\Enums\ReportStatus;
use App\Enums\ReputationTier;
use App\Enums\VerificationResponse;
use App\Models\ReportVerification;
use App\Models\User;
use App\Models\UserReputation;

final class ReputationService
{
    public function forUser(User $user, bool $fresh = false): UserReputation
    {
        if ($fresh) {
            return $this->recalculate($user);
        }

        $reputation = UserReputation::query()->where('user_id', $user->id)->first();

        if ($reputation === null) {
            return $this->recalculate($user);
        }

        return $reputation;
    }

    public function recalculate(User $user): UserReputation
    {
        $score = $this->calculateScore($user);
        $tier = $this->resolveTier($score);

        return UserReputation::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'score' => $score,
                'tier' => $tier,
                'trust_label' => $tier->label(),
            ],
        );
    }

    public function scoreFor(User $user): int
    {
        return $this->forUser($user)->score;
    }

    public function reporterConfidenceBonus(User $reporter): int
    {
        $score = $this->forUser($reporter)->score;
        $maxBonus = (int) config('citygen.reputation.reporter_confidence_bonus_max', 10);

        return (int) round(($score / 100) * $maxBonus);
    }

    private function calculateScore(User $user): int
    {
        $weights = config('citygen.reputation.weights', []);

        $reportsCount = $user->reports()->count();
        $verificationsCount = ReportVerification::query()
            ->where('verifier_id', $user->id)
            ->count();
        $communityVerifiedCount = $user->reports()
            ->where('status', ReportStatus::CommunityVerified)
            ->count();
        $resolvedCount = $user->reports()
            ->where('status', ReportStatus::Resolved)
            ->count();
        $helpfulVerifications = ReportVerification::query()
            ->where('verifier_id', $user->id)
            ->where('response', VerificationResponse::StillThere)
            ->count();

        $score = 0;
        $score += $reportsCount * (int) ($weights['report_created'] ?? 3);
        $score += $verificationsCount * (int) ($weights['verification_submitted'] ?? 2);
        $score += $helpfulVerifications * (int) ($weights['helpful_verification'] ?? 1);
        $score += $communityVerifiedCount * (int) ($weights['community_verified_report'] ?? 5);
        $score += $resolvedCount * (int) ($weights['resolved_report'] ?? 8);

        return max(0, min(100, $score));
    }

    private function resolveTier(int $score): ReputationTier
    {
        $thresholds = config('citygen.reputation.tiers', []);

        if ($score >= (int) ($thresholds['highly_trusted'] ?? 75)) {
            return ReputationTier::HighlyTrusted;
        }

        if ($score >= (int) ($thresholds['trusted'] ?? 50)) {
            return ReputationTier::Trusted;
        }

        if ($score >= (int) ($thresholds['reliable'] ?? 25)) {
            return ReputationTier::Reliable;
        }

        return ReputationTier::Newbie;
    }
}
