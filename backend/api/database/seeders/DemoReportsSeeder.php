<?php

namespace Database\Seeders;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoReportsSeeder extends Seeder
{
    public function run(): void
    {
        if (Report::query()
            ->whereBetween('latitude', [12.85, 13.05])
            ->whereBetween('longitude', [77.45, 77.70])
            ->exists()) {
            return;
        }

        $reporter = User::query()->where('email', 'admin@citygen.local')->first()
            ?? User::query()->first();

        if ($reporter === null) {
            return;
        }

        $categories = ReportCategory::query()
            ->whereIn('slug', ['pothole', 'flood', 'accident', 'construction', 'garbage'])
            ->get()
            ->keyBy('slug');

        $samples = [
            ['slug' => 'pothole', 'lat' => 12.9716, 'lng' => 77.5946, 'severity' => 'high', 'desc' => 'Large pothole near MG Road crossing.'],
            ['slug' => 'flood', 'lat' => 12.9750, 'lng' => 77.6063, 'severity' => 'critical', 'desc' => 'Waterlogging after rain.'],
            ['slug' => 'accident', 'lat' => 12.9763, 'lng' => 77.5929, 'severity' => 'high', 'desc' => 'Minor collision reported by citizens.'],
            ['slug' => 'construction', 'lat' => 12.9279, 'lng' => 77.6271, 'severity' => 'medium', 'desc' => 'Road work blocking one lane.'],
            ['slug' => 'garbage', 'lat' => 12.8996, 'lng' => 77.4820, 'severity' => 'medium', 'desc' => 'Overflowing bins near Kengeri junction.'],
            ['slug' => 'pothole', 'lat' => 12.9770, 'lng' => 77.5713, 'severity' => 'medium', 'desc' => 'Broken pavement near bus stand.'],
        ];

        foreach ($samples as $sample) {
            $category = $categories->get($sample['slug']);

            if ($category === null) {
                continue;
            }

            Report::query()->create([
                'reporter_id' => $reporter->id,
                'report_category_id' => $category->id,
                'severity' => $sample['severity'],
                'latitude' => $sample['lat'],
                'longitude' => $sample['lng'],
                'description' => $sample['desc'],
                'status' => ReportStatus::Reported,
                'confidence' => 45,
            ]);
        }
    }
}
