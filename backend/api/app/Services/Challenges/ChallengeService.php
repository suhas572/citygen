<?php

namespace App\Services\Challenges;

use App\Enums\ChallengeCriteriaType;
use App\Enums\NotificationType;
use App\Models\Challenge;
use App\Models\User;
use App\Models\UserChallengeProgress;
use App\Services\Notifications\NotificationService;
use App\Services\Rewards\CivicCoinService;
use Illuminate\Support\Collection;

final class ChallengeService
{
    public function __construct(
        private readonly CivicCoinService $coins,
        private readonly NotificationService $notifications,
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function activeForUser(User $user): Collection
    {
        $challenges = Challenge::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->orderBy('id')
            ->get();

        return $challenges->map(fn (Challenge $challenge) => $this->formatChallenge(
            $challenge,
            $this->progressFor($user, $challenge),
        ));
    }

    public function recordReport(User $user): void
    {
        $this->incrementForCriteria($user, ChallengeCriteriaType::ReportsCount);
    }

    public function recordVerification(User $user): void
    {
        $this->incrementForCriteria($user, ChallengeCriteriaType::VerificationsCount);
    }

    private function incrementForCriteria(User $user, ChallengeCriteriaType $criteriaType): void
    {
        $challenges = Challenge::query()
            ->where('is_active', true)
            ->where('criteria_type', $criteriaType)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->get();

        foreach ($challenges as $challenge) {
            $this->incrementProgress($user, $challenge);
        }
    }

    private function incrementProgress(User $user, Challenge $challenge): void
    {
        $record = UserChallengeProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'challenge_id' => $challenge->id,
            ],
            ['progress' => 0],
        );

        if ($record->completed_at !== null) {
            return;
        }

        $record->increment('progress');
        $record = $record->fresh();

        if ($record->progress < $challenge->target) {
            return;
        }

        $record->update(['completed_at' => now()]);

        $this->coins->credit(
            $user,
            $challenge->coin_reward,
            'challenge_completed',
            'challenge',
            $challenge->id,
            "challenge_completed:{$challenge->id}:{$user->id}",
        );

        $this->notifications->notify(
            $user,
            NotificationType::Challenge,
            'Challenge complete',
            "{$challenge->title} · +{$challenge->coin_reward} coins",
            ['challenge_slug' => $challenge->slug],
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function formatChallenge(Challenge $challenge, UserChallengeProgress $progress): array
    {
        return [
            'slug' => $challenge->slug,
            'title' => $challenge->title,
            'description' => $challenge->description,
            'criteria_type' => $challenge->criteria_type->value,
            'target' => $challenge->target,
            'progress' => min($progress->progress, $challenge->target),
            'coin_reward' => $challenge->coin_reward,
            'completed' => $progress->completed_at !== null,
            'completed_at' => $progress->completed_at?->toIso8601String(),
            'ends_at' => $challenge->ends_at?->toIso8601String(),
        ];
    }

    private function progressFor(User $user, Challenge $challenge): UserChallengeProgress
    {
        return UserChallengeProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'challenge_id' => $challenge->id,
            ],
            ['progress' => 0],
        );
    }
}
