<?php

namespace Database\Seeders;

use App\Models\AdoptArea;
use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class AdoptAreaSeeder extends Seeder
{
    public function run(): void
    {
        AdoptArea::query()->updateOrCreate(
            ['name' => 'Market Street Block'],
            [
                'description' => 'Help keep Market Street clear of hazards and litter between 5th and 7th.',
                'center_latitude' => 37.7879,
                'center_longitude' => -122.4074,
                'radius_meters' => 400,
                'max_adopters' => 5,
                'is_active' => true,
            ],
        );

        FeatureFlag::query()
            ->where('key', 'adopt_a_street')
            ->update(['enabled' => true]);
    }
}
