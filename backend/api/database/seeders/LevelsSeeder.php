<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelsSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['number' => 1, 'name' => 'Observer', 'min_xp' => 0, 'sort_order' => 1],
            ['number' => 2, 'name' => 'Helper', 'min_xp' => 100, 'sort_order' => 2],
            ['number' => 3, 'name' => 'Contributor', 'min_xp' => 300, 'sort_order' => 3],
            ['number' => 4, 'name' => 'Guardian', 'min_xp' => 700, 'sort_order' => 4],
            ['number' => 5, 'name' => 'Champion', 'min_xp' => 1500, 'sort_order' => 5],
            ['number' => 6, 'name' => 'Legend', 'min_xp' => 3000, 'sort_order' => 6],
        ];

        foreach ($levels as $level) {
            Level::query()->updateOrCreate(
                ['number' => $level['number']],
                $level,
            );
        }
    }
}
