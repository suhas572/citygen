<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingsSeeder extends Seeder
{
    public function run(): void
    {
        AppSetting::query()->updateOrCreate(
            ['key' => 'config.version'],
            [
                'group' => 'platform',
                'value' => ['value' => '1'],
                'value_type' => 'json',
                'is_public' => true,
            ],
        );

        AppSetting::query()->updateOrCreate(
            ['key' => 'navigation.policy'],
            [
                'group' => 'navigation',
                'value' => [
                    'corridor_width_meters' => config('citygen.navigation.corridor_width_meters'),
                    'max_safer_extra_minutes' => config('citygen.navigation.max_safer_extra_minutes'),
                    'hazard_lookahead_meters' => config('citygen.navigation.hazard_lookahead_meters'),
                    'hazard_warning_cooldown_seconds' => config('citygen.navigation.hazard_warning_cooldown_seconds'),
                ],
                'value_type' => 'json',
                'is_public' => true,
            ],
        );

        AppSetting::query()->updateOrCreate(
            ['key' => 'rewards.display'],
            [
                'group' => 'rewards',
                'value' => [
                    'xp_report_created' => config('citygen.xp.report_created'),
                    'xp_verification_submitted' => config('citygen.xp.verification_submitted'),
                    'xp_comment_created' => config('citygen.xp.comment_created'),
                ],
                'value_type' => 'json',
                'is_public' => true,
            ],
        );

        AppSetting::query()->updateOrCreate(
            ['key' => 'platform.limits'],
            [
                'group' => 'platform',
                'value' => [
                    'comment_max_length' => config('citygen.comments.max_length'),
                    'media_max_size_kb' => config('citygen.media.max_size_kb'),
                ],
                'value_type' => 'json',
                'is_public' => true,
            ],
        );
    }
}
