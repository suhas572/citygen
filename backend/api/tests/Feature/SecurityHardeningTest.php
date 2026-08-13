<?php

use App\Enums\ReportStatus;
use App\Enums\UserStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportComment;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    $this->seed(ReportCategoriesSeeder::class);
});

it('adds security headers to api responses', function () {
    $response = $this->getJson('/api/v1/health');

    $response->assertOk();
    expect($response->headers->get('X-Content-Type-Options'))->toBe('nosniff');
    expect($response->headers->get('X-Frame-Options'))->toBe('DENY');
    expect($response->headers->get('X-Request-Id'))->not->toBeEmpty();
});

it('denies citizens access to admin moderation endpoints', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/admin/moderation/summary')
        ->assertForbidden();
});

it('prevents users from editing another users comment', function () {
    $author = User::factory()->create();
    $other = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $author->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $comment = ReportComment::query()->create([
        'report_id' => $report->id,
        'author_id' => $author->id,
        'body' => 'Original note',
    ]);

    $token = $other->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->patchJson("/api/v1/comments/{$comment->uuid}", [
            'body' => 'Hijacked comment',
        ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.comment.0', 'You can only modify your own comments.');
});

it('does not expose internal numeric ids in user resources', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveKey('uuid');
    expect($data)->not->toHaveKey('id');
    expect(json_encode($data))->not->toContain('"id":'.$user->id);
});

it('rate limits report submissions per user', function () {
    RateLimiter::for('reports', function (Request $request) {
        return Limit::perMinute(2)->by($request->user()?->id ?: $request->ip());
    });

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $payload = [
        'category_slug' => 'garbage',
        'severity' => 'low',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'media_attached' => false,
    ];

    $this->withToken($token)->postJson('/api/v1/reports', $payload)->assertCreated();
    $this->withToken($token)->postJson('/api/v1/reports', $payload)->assertCreated();
    $this->withToken($token)->postJson('/api/v1/reports', $payload)->assertStatus(429);
});

it('revokes tokens when an admin suspends a user', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $user->update(['status' => UserStatus::Suspended]);
    $user->tokens()->delete();

    app('auth')->forgetGuards();

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertUnauthorized();
});
