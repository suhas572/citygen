<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class FeatureFlagsSeeder extends Seeder
{
    public function run(): void
    {
        $flags = [
            ['key' => 'comments', 'label' => 'Comments', 'enabled' => true],
            ['key' => 'verification', 'label' => 'Community verification', 'enabled' => true],
            ['key' => 'navigation', 'label' => 'Navigation', 'enabled' => true],
            ['key' => 'safer_routing', 'label' => 'Safer routing', 'enabled' => true],
            ['key' => 'xp', 'label' => 'XP + levels', 'enabled' => true],
            ['key' => 'badges', 'label' => 'Badges', 'enabled' => true],
            ['key' => 'leaderboard', 'label' => 'Leaderboard', 'enabled' => true],
            ['key' => 'coins', 'label' => 'Civic coins', 'enabled' => true],
            ['key' => 'challenges', 'label' => 'Weekly challenges', 'enabled' => true],
            ['key' => 'sos', 'label' => 'SOS', 'enabled' => false],
            ['key' => 'polls', 'label' => 'Civic polls', 'enabled' => false],
            ['key' => 'adopt_a_street', 'label' => 'Adopt-a-street', 'enabled' => false],
            ['key' => 'government', 'label' => 'Government workflow', 'enabled' => false],
            ['key' => 'ai', 'label' => 'AI enhancements', 'enabled' => false],
        ];

        foreach ($flags as $flag) {
            FeatureFlag::query()->updateOrCreate(
                ['key' => $flag['key']],
                [
                    'scope' => 'global',
                    'enabled' => $flag['enabled'],
                    'label' => $flag['label'],
                ],
            );
        }
    }
}
