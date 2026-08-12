<?php

namespace Database\Seeders;

use App\Enums\PollStatus;
use App\Models\FeatureFlag;
use App\Models\Poll;
use Illuminate\Database\Seeder;

class PollSeeder extends Seeder
{
    public function run(): void
    {
        $poll = Poll::query()->updateOrCreate(
            ['title' => 'Downtown bike lane pilot'],
            [
                'description' => 'Should the city extend protected bike lanes on Market Street?',
                'status' => PollStatus::Active,
                'opens_at' => now()->subDay(),
                'closes_at' => now()->addDays(14),
            ],
        );

        if ($poll->options()->count() === 0) {
            $poll->options()->createMany([
                ['label' => 'Yes, extend lanes', 'sort_order' => 0],
                ['label' => 'No, keep current layout', 'sort_order' => 1],
                ['label' => 'Need more information', 'sort_order' => 2],
            ]);
        }

        FeatureFlag::query()
            ->where('key', 'polls')
            ->update(['enabled' => true]);
    }
}
