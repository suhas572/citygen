<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class AiSeeder extends Seeder
{
    public function run(): void
    {
        FeatureFlag::query()
            ->where('key', 'ai')
            ->update(['enabled' => true]);
    }
}
