<?php

namespace Database\Seeders;

use App\Enums\BadgeCriteriaType;
use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgesSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'slug' => 'first-report',
                'name' => 'First Report',
                'description' => 'Submitted your first report.',
                'icon_key' => 'first_report',
                'criteria_type' => BadgeCriteriaType::ReportsCount,
                'criteria_value' => 1,
                'sort_order' => 1,
            ],
            [
                'slug' => 'watchful-eye',
                'name' => 'Watchful Eye',
                'description' => 'Verified 10 nearby reports.',
                'icon_key' => 'watchful_eye',
                'criteria_type' => BadgeCriteriaType::VerificationsCount,
                'criteria_value' => 10,
                'sort_order' => 2,
            ],
            [
                'slug' => 'road-guardian',
                'name' => 'Road Guardian',
                'description' => 'Submitted 10 reports.',
                'icon_key' => 'road_guardian',
                'criteria_type' => BadgeCriteriaType::ReportsCount,
                'criteria_value' => 10,
                'sort_order' => 3,
            ],
            [
                'slug' => 'community-helper',
                'name' => 'Community Helper',
                'description' => 'Received 25 confirmations.',
                'icon_key' => 'community_helper',
                'criteria_type' => BadgeCriteriaType::ConfirmationsReceived,
                'criteria_value' => 25,
                'sort_order' => 4,
            ],
            [
                'slug' => 'local-hero',
                'name' => 'Local Hero',
                'description' => 'Helped resolve 5 issues.',
                'icon_key' => 'local_hero',
                'criteria_type' => BadgeCriteriaType::ResolvedReports,
                'criteria_value' => 5,
                'sort_order' => 5,
            ],
            [
                'slug' => 'city-champion',
                'name' => 'City Champion',
                'description' => 'Reach Level 5.',
                'icon_key' => 'city_champion',
                'criteria_type' => BadgeCriteriaType::LevelNumber,
                'criteria_value' => 5,
                'sort_order' => 6,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->updateOrCreate(
                ['slug' => $badge['slug']],
                $badge,
            );
        }
    }
}
