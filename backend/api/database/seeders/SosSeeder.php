<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use App\Models\SosConfig;
use Illuminate\Database\Seeder;

class SosSeeder extends Seeder
{
    public function run(): void
    {
        SosConfig::query()->updateOrCreate(
            ['key' => 'default'],
            [
                'disclaimer' => 'CityGen SOS does not replace official emergency services. Call your local emergency number if you are in immediate danger.',
                'emergency_numbers' => [
                    ['label' => 'Police', 'number' => '100'],
                    ['label' => 'Ambulance', 'number' => '108'],
                ],
                'enabled_types' => ['medical', 'safety', 'fire', 'other'],
                'is_active' => true,
            ],
        );

        FeatureFlag::query()
            ->where('key', 'sos')
            ->update(['enabled' => true]);
    }
}
