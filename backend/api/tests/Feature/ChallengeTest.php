<?php

use App\Enums\ReportStatus;
use App\Models\Challenge;
use App\Models\CivicCoinAccount;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Models\UserChallengeProgress;
use App\Services\Challenges\ChallengeService;
use App\Services\Rewards\CivicCoinService;
use Database\Seeders\ChallengesSeeder;
use Database\Seeders\LevelsSeeder;
use Database\Seeders\ReportCategoriesSeeder;

beforeEach(function () {
    $this->seed(LevelsSeeder::class);
    $this->seed(ChallengesSeeder::class);
});

it('requires authentication to fetch active challenges', function () {
    $this->getJson('/api/v1/challenges/active')->assertUnauthorized();
});

it('lists active challenges with progress for the user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $challenge = Challenge::query()->where('slug', 'weekly-reporter')->firstOrFail();

    UserChallengeProgress::query()->create([
        'user_id' => $user->id,
        'challenge_id' => $challenge->id,
        'progress' => 2,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/challenges/active')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.slug', 'weekly-reporter')
        ->assertJsonPath('data.0.progress', 2)
        ->assertJsonPath('data.0.target', 3)
        ->assertJsonPath('data.0.completed', false);
});

it('returns civic coin balance', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    CivicCoinAccount::query()->create([
        'user_id' => $user->id,
        'balance' => 42,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/coins/balance')
        ->assertOk()
        ->assertJsonPath('data.balance', 42);
});

it('awards civic coins when a weekly challenge is completed', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $challenge = Challenge::query()->where('slug', 'weekly-reporter')->firstOrFail();

    UserChallengeProgress::query()->create([
        'user_id' => $user->id,
        'challenge_id' => $challenge->id,
        'progress' => 2,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/reports', [
            'category_slug' => 'pothole',
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'media_attached' => true,
        ])
        ->assertCreated();

    expect(UserChallengeProgress::query()
        ->where('user_id', $user->id)
        ->where('challenge_id', $challenge->id)
        ->value('completed_at'))->not->toBeNull();

    expect(app(CivicCoinService::class)->balance($user->fresh()))->toBe(15);

    $this->assertDatabaseHas('notifications', [
        'user_id' => $user->id,
        'type' => 'challenge',
        'title' => 'Challenge complete',
    ]);
});

it('tracks verification challenge progress', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $owner = User::factory()->create();
    $verifier = User::factory()->create();
    $token = $verifier->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $owner->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    app(ChallengeService::class)->recordVerification($verifier);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/verifications", [
            'response' => 'still_there',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ])
        ->assertCreated();

    $challenge = Challenge::query()->where('slug', 'weekly-verifier')->firstOrFail();

    expect(UserChallengeProgress::query()
        ->where('user_id', $verifier->id)
        ->where('challenge_id', $challenge->id)
        ->value('progress'))->toBe(2);
});
