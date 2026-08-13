<?php

use App\Models\Badge;
use App\Models\User;
use App\Models\UserBadge;
use App\Services\Badges\BadgeService;
use Database\Seeders\BadgesSeeder;
use Database\Seeders\LevelsSeeder;
use Database\Seeders\ReportCategoriesSeeder;

beforeEach(function () {
    $this->seed(LevelsSeeder::class);
    $this->seed(BadgesSeeder::class);
});

it('requires authentication to list badges', function () {
    $this->getJson('/api/v1/badges')->assertUnauthorized();
});

it('lists badge catalog with earned status for the user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $badge = Badge::query()->where('slug', 'first-report')->firstOrFail();

    UserBadge::query()->create([
        'user_id' => $user->id,
        'badge_id' => $badge->id,
        'earned_at' => now(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/badges')
        ->assertOk()
        ->assertJsonCount(6, 'data')
        ->assertJsonPath('data.0.slug', 'first-report')
        ->assertJsonPath('data.0.earned', true)
        ->assertJsonPath('data.1.earned', false);
});

it('awards first report badge when a report is created', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/reports', [
            'category_slug' => 'pothole',
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'media_attached' => true,
        ])
        ->assertCreated();

    expect(UserBadge::query()->where('user_id', $user->id)->count())->toBe(1);

    $this->withToken($token)
        ->getJson('/api/v1/badges')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'first-report')
        ->assertJsonPath('data.0.earned', true)
        ->assertJsonPath('data.0.progress', 1);
});

it('does not double award the same badge', function () {
    $user = User::factory()->create();
    $badge = Badge::query()->where('slug', 'first-report')->firstOrFail();

    UserBadge::query()->create([
        'user_id' => $user->id,
        'badge_id' => $badge->id,
        'earned_at' => now(),
    ]);

    app(BadgeService::class)->evaluateAndAward($user);

    expect(UserBadge::query()->where('user_id', $user->id)->count())->toBe(1);
});

it('creates a badge notification when a badge is earned', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/reports', [
            'category_slug' => 'pothole',
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'media_attached' => true,
        ])
        ->assertCreated();

    $this->assertDatabaseHas('notifications', [
        'user_id' => $user->id,
        'type' => 'badge',
        'title' => 'Badge unlocked',
    ]);
});
