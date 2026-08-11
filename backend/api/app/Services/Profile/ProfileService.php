<?php

namespace App\Services\Profile;

use App\Enums\LeaderboardPeriod;
use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\ReportVerification;
use App\Models\User;
use App\Models\UserProfile;
use App\Services\Leaderboards\LeaderboardService;
use App\Services\Reputation\ReputationService;
use App\Services\Rewards\XpService;
use Illuminate\Support\Facades\DB;

final class ProfileService
{
    public function __construct(
        private readonly XpService $xp,
        private readonly ReputationService $reputation,
        private readonly LeaderboardService $leaderboards,
    ) {}

    public function ensureProfile(User $user): UserProfile
    {
        return $user->profile()->firstOrCreate([], [
            'display_name' => $user->name,
        ]);
    }

    /**
     * @param  array{name?: string, display_name?: ?string, bio?: ?string, home_city?: ?string}  $attributes
     */
    public function updateProfile(User $user, array $attributes): User
    {
        return DB::transaction(function () use ($user, $attributes) {
            $profile = $this->ensureProfile($user);

            if (array_key_exists('name', $attributes)) {
                $user->forceFill(['name' => $attributes['name']])->save();
            }

            $profileAttributes = collect($attributes)
                ->only(['display_name', 'bio', 'home_city'])
                ->all();

            if ($profileAttributes !== []) {
                $profile->fill($profileAttributes)->save();
            }

            return $user->fresh(['profile']);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function impactSummary(User $user): array
    {
        $this->ensureProfile($user);

        $reportsCount = $user->reports()->count();
        $verificationsCount = ReportVerification::query()
            ->where('verifier_id', $user->id)
            ->count();
        $resolvedCount = $user->reports()
            ->where('status', ReportStatus::Resolved)
            ->count();
        $peopleHelped = (int) ReportVerification::query()
            ->where('response', VerificationResponse::StillThere)
            ->whereHas('report', fn ($query) => $query->where('reporter_id', $user->id))
            ->count();

        $level = $this->xp->levelSummary($user);
        $reputation = $this->reputation->forUser($user);

        return [
            'reports_count' => $reportsCount,
            'verifications_count' => $verificationsCount,
            'resolved_count' => $resolvedCount,
            'people_helped' => $peopleHelped,
            'trust_label' => $reputation->trust_label,
            'reputation' => [
                'score' => $reputation->score,
                'tier' => $reputation->tier->value,
            ],
            'level' => [
                'number' => $level['number'],
                'name' => $level['name'],
                'xp' => $level['xp'],
                'xp_to_next' => $level['xp_to_next'],
                'progress' => $level['progress'],
                'total_xp' => $level['total_xp'],
            ],
            'leaderboard_rank' => $this->leaderboards->rankForUser($user, LeaderboardPeriod::Week),
        ];
    }
}
