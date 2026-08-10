<?php

use App\Enums\AuthProviderType;
use App\Enums\UserStatus;
use App\Models\OtpChallenge;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

it('registers a user with email and returns a sanctum token', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Asha Kumar',
        'email' => 'asha@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.user.email', 'asha@example.com')
        ->assertJsonStructure([
            'data' => [
                'token',
                'token_type',
                'user' => ['uuid', 'profile' => ['display_name']],
            ],
        ]);

    $this->assertDatabaseHas('users', ['email' => 'asha@example.com']);
    $this->assertDatabaseHas('auth_providers', [
        'provider' => AuthProviderType::Email->value,
        'provider_user_id' => 'asha@example.com',
    ]);
});

it('logs in with valid credentials and revokes prior tokens on new login', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'password123',
    ]);

    $first = $this->postJson('/api/v1/auth/login', [
        'email' => 'login@example.com',
        'password' => 'password123',
    ])->assertOk();

    $second = $this->postJson('/api/v1/auth/login', [
        'email' => 'login@example.com',
        'password' => 'password123',
    ])->assertOk();

    expect($first->json('data.token'))->not->toBe($second->json('data.token'));
    expect($user->tokens()->count())->toBe(1);
});

it('rejects invalid login credentials', function () {
    User::factory()->create([
        'email' => 'wrong@example.com',
        'password' => 'password123',
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'wrong@example.com',
        'password' => 'not-the-password',
    ])->assertUnprocessable()->assertJsonPath('code', 'validation_error');
});

it('verifies phone otp and signs in', function () {
    $phone = '+14155550123';
    $code = '123456';

    OtpChallenge::query()->create([
        'phone' => $phone,
        'code_hash' => Hash::make($code),
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/v1/auth/otp/verify', [
        'phone' => $phone,
        'code' => $code,
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.user.phone', $phone);

    $this->assertDatabaseHas('users', ['phone' => $phone]);
});

it('returns current user from me endpoint', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.uuid', $user->uuid)
        ->assertJsonPath('data.name', $user->name)
        ->assertJsonStructure(['data' => ['profile' => ['display_name', 'bio', 'home_city']]]);
});

it('logs out and invalidates the current token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/auth/logout')
        ->assertOk();

    expect($user->fresh()->tokens)->toHaveCount(0);

    app('auth')->forgetGuards();

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertUnauthorized();
});

it('blocks suspended users from signing in', function () {
    User::factory()->create([
        'email' => 'blocked@example.com',
        'password' => 'password123',
        'status' => UserStatus::Suspended,
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'blocked@example.com',
        'password' => 'password123',
    ])->assertUnprocessable();
});

it('authenticates google social sign in when token is valid', function () {
    config(['citygen.auth.google_client_id' => 'google-client-id']);

    Http::fake([
        'oauth2.googleapis.com/tokeninfo*' => Http::response([
            'sub' => 'google-user-1',
            'email' => 'google@example.com',
            'name' => 'Google User',
            'aud' => 'google-client-id',
        ]),
    ]);

    $response = $this->postJson('/api/v1/auth/social/google', [
        'id_token' => 'valid-google-token',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.user.email', 'google@example.com');

    $this->assertDatabaseHas('auth_providers', [
        'provider' => AuthProviderType::Google->value,
        'provider_user_id' => 'google-user-1',
    ]);
});
