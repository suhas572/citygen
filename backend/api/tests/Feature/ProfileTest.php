<?php

use App\Models\User;
use App\Models\UserProfile;

it('returns profile payload from me endpoint', function () {
    $user = User::factory()->create(['name' => 'Asha Kumar']);
    UserProfile::query()->create([
        'user_id' => $user->id,
        'display_name' => 'Asha K.',
        'bio' => 'Helping my neighborhood.',
        'home_city' => 'San Francisco',
    ]);

    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.uuid', $user->uuid)
        ->assertJsonPath('data.profile.display_name', 'Asha K.')
        ->assertJsonPath('data.profile.bio', 'Helping my neighborhood.')
        ->assertJsonPath('data.profile.home_city', 'San Francisco');
});

it('creates a profile on first me request when missing', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.profile.display_name', $user->name);

    $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id]);
});

it('updates profile fields via patch me', function () {
    $user = User::factory()->create(['name' => 'Old Name']);
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->patchJson('/api/v1/me', [
            'name' => 'New Name',
            'display_name' => 'Citizen New',
            'bio' => 'Short bio',
            'home_city' => 'Austin',
        ])
        ->assertOk()
        ->assertJsonPath('data.name', 'New Name')
        ->assertJsonPath('data.profile.display_name', 'Citizen New')
        ->assertJsonPath('data.profile.bio', 'Short bio')
        ->assertJsonPath('data.profile.home_city', 'Austin');
});

it('returns impact summary scaffold from me impact endpoint', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me/impact')
        ->assertOk()
        ->assertJsonPath('data.reports_count', 0)
        ->assertJsonPath('data.trust_label', 'New citizen')
        ->assertJsonPath('data.level.name', 'Observer');
});

it('rejects unauthenticated profile updates', function () {
    $this->patchJson('/api/v1/me', ['name' => 'Hacker'])
        ->assertUnauthorized();
});
