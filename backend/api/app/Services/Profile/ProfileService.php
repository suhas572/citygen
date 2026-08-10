<?php

namespace App\Services\Profile;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;

final class ProfileService
{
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

        return [
            'reports_count' => 0,
            'verifications_count' => 0,
            'resolved_count' => 0,
            'people_helped' => 0,
            'trust_label' => 'New citizen',
            'level' => [
                'number' => 1,
                'name' => 'Observer',
                'xp' => 0,
                'xp_to_next' => 100,
                'progress' => 0.0,
            ],
            'leaderboard_rank' => null,
        ];
    }
}
