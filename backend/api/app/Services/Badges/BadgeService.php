<?php

namespace App\Services\Badges;

use App\Enums\NotificationType;
use App\Models\Badge;
use App\Models\User;
use App\Models\UserBadge;
use App\Services\Notifications\NotificationService;
use Illuminate\Support\Collection;

final class BadgeService
{
    public function __construct(
        private readonly BadgeProgressCalculator $progress,
        private readonly NotificationService $notifications,
    ) {}

    /**
     * @return Collection<int, array{
     *     slug: string,
     *     name: string,
     *     description: string,
     *     icon_key: string|null,
     *     earned: bool,
     *     earned_at: string|null,
     *     progress: int,
     *     target: int
     * }>
     */
    public function catalogForUser(User $user): Collection
    {
        $earned = UserBadge::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('badge_id');

        return Badge::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Badge $badge) use ($user, $earned): array {
                $award = $earned->get($badge->id);

                return [
                    'slug' => $badge->slug,
                    'name' => $badge->name,
                    'description' => $badge->description,
                    'icon_key' => $badge->icon_key,
                    'earned' => $award !== null,
                    'earned_at' => $award?->earned_at?->toIso8601String(),
                    'progress' => min(
                        $this->progress->progressFor($user, $badge),
                        $badge->criteria_value,
                    ),
                    'target' => $badge->criteria_value,
                ];
            });
    }

    /**
     * @return list<UserBadge>
     */
    public function evaluateAndAward(User $user): array
    {
        $awarded = [];

        $earnedIds = UserBadge::query()
            ->where('user_id', $user->id)
            ->pluck('badge_id')
            ->all();

        $badges = Badge::query()
            ->where('is_active', true)
            ->when($earnedIds !== [], fn ($query) => $query->whereNotIn('id', $earnedIds))
            ->get();

        foreach ($badges as $badge) {
            if (! $this->progress->isEligible($user, $badge)) {
                continue;
            }

            $award = UserBadge::query()->create([
                'user_id' => $user->id,
                'badge_id' => $badge->id,
                'earned_at' => now(),
            ]);

            $this->notifications->notify(
                $user,
                NotificationType::Badge,
                'Badge unlocked',
                $badge->name,
                ['badge_slug' => $badge->slug],
            );

            $awarded[] = $award;
        }

        return $awarded;
    }
}
