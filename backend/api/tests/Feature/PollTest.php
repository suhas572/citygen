<?php

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\User;
use App\Support\Rbac\AdminRole;
use Database\Seeders\FeatureFlagsSeeder;
use Database\Seeders\PollSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(PollSeeder::class);
    app(\App\Services\Platform\FeatureFlagService::class)->forgetCache();
});

it('lists active civic polls when feature is enabled', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/polls/active')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Downtown bike lane pilot');
});

it('rejects poll listing when feature flag is off', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    \App\Models\FeatureFlag::query()->where('key', 'polls')->update(['enabled' => false]);
    app(\App\Services\Platform\FeatureFlagService::class)->forgetCache();

    $this->withToken($token)
        ->getJson('/api/v1/polls/active')
        ->assertStatus(422);
});

it('lets citizens vote once in an open poll', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $poll = Poll::query()->firstOrFail();
    $option = $poll->options()->firstOrFail();

    $this->withToken($token)
        ->postJson("/api/v1/polls/{$poll->uuid}/vote", [
            'option_uuid' => $option->uuid,
        ])
        ->assertOk()
        ->assertJsonPath('data.user_vote_option_uuid', $option->uuid);

    $this->assertDatabaseHas('poll_votes', [
        'poll_id' => $poll->id,
        'user_id' => $user->id,
        'poll_option_id' => $option->id,
    ]);
});

it('prevents duplicate votes in the same poll', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $poll = Poll::query()->firstOrFail();
    $options = $poll->options()->get();

    PollVote::query()->create([
        'poll_id' => $poll->id,
        'poll_option_id' => $options[0]->id,
        'user_id' => $user->id,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/polls/{$poll->uuid}/vote", [
            'option_uuid' => $options[1]->uuid,
        ])
        ->assertStatus(422);
});

it('lets government admins create polls with options', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/admin/polls', [
            'title' => 'Park hours survey',
            'description' => 'When should neighborhood parks close?',
            'status' => 'active',
            'options' => ['8 PM', '10 PM'],
        ])
        ->assertCreated()
        ->assertJsonPath('data.title', 'Park hours survey')
        ->assertJsonCount(2, 'data.options');
});

it('lets government admins close polls', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $poll = Poll::query()->firstOrFail();

    $this->withToken($token)
        ->postJson("/api/v1/admin/polls/{$poll->uuid}/close")
        ->assertOk()
        ->assertJsonPath('data.status', 'closed');
});
