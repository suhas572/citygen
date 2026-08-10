<?php

namespace Database\Seeders;

use App\Enums\NavigationImpact;
use App\Enums\ReportSeverity;
use App\Models\ReportCategory;
use Illuminate\Database\Seeder;

class ReportCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'pothole',
                'name' => 'Pothole',
                'icon_key' => 'pothole',
                'sort_order' => 1,
                'requires_media' => true,
                'default_severity' => ReportSeverity::High,
                'allowed_severities' => [ReportSeverity::Medium, ReportSeverity::High, ReportSeverity::Critical],
                'navigation_impact' => NavigationImpact::High,
                'lifetime_hours' => 168,
                'verification_interval_hours' => 24,
            ],
            [
                'slug' => 'flood',
                'name' => 'Flooding',
                'icon_key' => 'flood',
                'sort_order' => 2,
                'default_severity' => ReportSeverity::Critical,
                'allowed_severities' => [ReportSeverity::High, ReportSeverity::Critical],
                'navigation_impact' => NavigationImpact::High,
                'lifetime_hours' => 48,
                'verification_interval_hours' => 6,
            ],
            [
                'slug' => 'accident',
                'name' => 'Accident',
                'icon_key' => 'accident',
                'sort_order' => 3,
                'default_severity' => ReportSeverity::High,
                'allowed_severities' => [ReportSeverity::Medium, ReportSeverity::High, ReportSeverity::Critical],
                'navigation_impact' => NavigationImpact::High,
                'lifetime_hours' => 12,
                'verification_interval_hours' => 2,
            ],
            [
                'slug' => 'garbage',
                'name' => 'Garbage',
                'icon_key' => 'garbage',
                'sort_order' => 4,
                'default_severity' => ReportSeverity::Low,
                'allowed_severities' => [ReportSeverity::Low, ReportSeverity::Medium],
                'navigation_impact' => NavigationImpact::Low,
                'lifetime_hours' => 336,
                'verification_interval_hours' => 72,
            ],
            [
                'slug' => 'streetlight',
                'name' => 'Streetlight Failure',
                'icon_key' => 'streetlight',
                'sort_order' => 5,
                'default_severity' => ReportSeverity::Medium,
                'allowed_severities' => [ReportSeverity::Low, ReportSeverity::Medium, ReportSeverity::High],
                'navigation_impact' => NavigationImpact::Medium,
                'lifetime_hours' => 720,
                'verification_interval_hours' => 168,
            ],
            [
                'slug' => 'tree',
                'name' => 'Fallen Tree',
                'icon_key' => 'tree',
                'sort_order' => 6,
                'default_severity' => ReportSeverity::High,
                'allowed_severities' => [ReportSeverity::Medium, ReportSeverity::High, ReportSeverity::Critical],
                'navigation_impact' => NavigationImpact::High,
                'lifetime_hours' => 72,
                'verification_interval_hours' => 12,
            ],
            [
                'slug' => 'construction',
                'name' => 'Construction Hazard',
                'icon_key' => 'construction',
                'sort_order' => 7,
                'default_severity' => ReportSeverity::Medium,
                'allowed_severities' => [ReportSeverity::Low, ReportSeverity::Medium, ReportSeverity::High],
                'navigation_impact' => NavigationImpact::Medium,
                'lifetime_hours' => 168,
                'verification_interval_hours' => 24,
            ],
            [
                'slug' => 'other',
                'name' => 'Other',
                'icon_key' => 'other',
                'sort_order' => 99,
                'default_severity' => ReportSeverity::Medium,
                'allowed_severities' => ReportSeverity::cases(),
                'navigation_impact' => NavigationImpact::Medium,
                'lifetime_hours' => 168,
                'verification_interval_hours' => 24,
            ],
        ];

        foreach ($categories as $category) {
            ReportCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    ...$category,
                    'allowed_severities' => array_map(
                        fn (ReportSeverity $severity) => $severity->value,
                        $category['allowed_severities'],
                    ),
                    'is_enabled' => true,
                ],
            );
        }
    }
}
