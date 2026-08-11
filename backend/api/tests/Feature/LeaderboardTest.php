<?php

use App\Enums\XpAction;
use App\Models\User;
use App\Models\XpLedgerEntry;
use App\Services\Leaderboards\LeaderboardService;
use Database\Seeders\LevelsSeeder;

beforeEach(function () {
    $this->seed(LevelsSeeder::class);
});

it('requires authentication to fetch leaderboards', function () {
    $this->getJson('/api/v1/leaderboards')->assertUnauthorized();
});

it('returns leaderboard entries ranked by weekly xp', function () {
    $alice = User::factory()->create(['name' => 'Alice']);
    $bob = User::factory()->create(['name' => 'Bob']);
    $viewer = User::factory()->create(['name' => 'Charlie']);
    $token = $viewer->createToken('test')->plainTextToken;

    XpLedgerEntry::query()->create([
        'user_id' => $alice->id,
        'action' => XpAction::ReportCreated,
        'amount' => 40,
        'created_at' => now(),
    ]);
    XpLedgerEntry::query()->create([
        'user_id' => $bob->id,
        'action' => XpAction::ReportCreated,
        'amount' => 20,
        'created_at' => now(),
    ]);
    XpLedgerEntry::query()->create([
        'user_id' => $viewer->id,
        'action' => XpAction::ReportCreated,
        'amount' => 10,
        'created_at' => now(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/leaderboards?period=week')
        ->assertOk()
        ->assertJsonPath('data.period', 'week')
        ->assertJsonPath('data.entries.0.display_name', 'Alice')
        ->assertJsonPath('data.entries.0.xp', 40)
        ->assertJsonPath('data.entries.1.display_name', 'Bob')
        ->assertJsonPath('data.current_user_rank', 3);
});

it('supports month and all-time leaderboard periods', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    XpLedgerEntry::query()->create([
        'user_id' => $user->id,
        'action' => XpAction::ReportCreated,
        'amount' => 15,
        'created_at' => now()->subMonths(2),
    ]);
    XpLedgerEntry::query()->create([
        'user_id' => $user->id,
        'action' => XpAction::ReportCreated,
        'amount' => 5,
        'created_at' => now(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/leaderboards?period=month')
        ->assertOk()
        ->assertJsonPath('data.entries.0.xp', 5);

    $this->withToken($token)
        ->getJson('/api/v1/leaderboards?period=all')
        ->assertOk()
        ->assertJsonPath('data.entries.0.xp', 20);
});

it('includes weekly leaderboard rank in impact summary', function () {
    $leader = User::factory()->create(['name' => 'Leader']);
    $user = User::factory()->create(['name' => 'You']);
    $token = $user->createToken('test')->plainTextToken;

    XpLedgerEntry::query()->create([
        'user_id' => $leader->id,
        'action' => XpAction::ReportCreated,
        'amount' => 50,
        'created_at' => now(),
    ]);
    XpLedgerEntry::query()->create([
        'user_id' => $user->id,
        'action' => XpAction::ReportCreated,
        'amount' => 10,
        'created_at' => now(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/me/impact')
        ->assertOk()
        ->assertJsonPath('data.leaderboard_rank', 2);
});

it('returns null rank when user has no xp in period', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    expect(app(LeaderboardService::class)->rankForUser($user))->toBeNull();

    $this->withToken($token)
        ->getJson('/api/v1/me/impact')
        ->assertOk()
        ->assertJsonPath('data.leaderboard_rank', null);
});
