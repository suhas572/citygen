<?php

namespace Database\Seeders;

use App\Enums\ChallengeCriteriaType;
use App\Models\Challenge;
use Illuminate\Database\Seeder;

class ChallengesSeeder extends Seeder
{
    public function run(): void
    {
        $startsAt = now()->startOfWeek();
        $endsAt = now()->endOfWeek();

        $challenges = [
            [
                'slug' => 'weekly-reporter',
                'title' => 'Weekly Reporter',
                'description' => 'Submit 3 hazard reports this week.',
                'criteria_type' => ChallengeCriteriaType::ReportsCount,
                'target' => 3,
                'coin_reward' => 15,
            ],
            [
                'slug' => 'weekly-verifier',
                'title' => 'Watchful Week',
                'description' => 'Verify 5 nearby reports this week.',
                'criteria_type' => ChallengeCriteriaType::VerificationsCount,
                'target' => 5,
                'coin_reward' => 20,
            ],
        ];

        foreach ($challenges as $challenge) {
            Challenge::query()->updateOrCreate(
                ['slug' => $challenge['slug']],
                [
                    ...$challenge,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'is_active' => true,
                ],
            );
        }
    }
}
