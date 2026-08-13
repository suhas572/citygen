<?php

use App\Enums\NotificationType;
use App\Enums\ReportStatus;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Notifications\NotificationService;
use Database\Seeders\ReportCategoriesSeeder;
use Illuminate\Support\Facades\Log;

it('requires authentication to list notifications', function () {
    $this->getJson('/api/v1/notifications')->assertUnauthorized();
});

it('lists notifications for the authenticated user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    Notification::query()->create([
        'user_id' => $user->id,
        'type' => NotificationType::Comment->value,
        'title' => 'New comment on your report',
        'body' => 'Thanks for reporting this.',
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/notifications')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'New comment on your report');
});

it('marks notifications as read', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $notification = Notification::query()->create([
        'user_id' => $user->id,
        'type' => NotificationType::Comment->value,
        'title' => 'Unread',
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/notifications/read', [
            'uuids' => [$notification->uuid],
        ])
        ->assertOk()
        ->assertJsonPath('data.updated', 1)
        ->assertJsonPath('data.unread_count', 0);

    expect($notification->fresh()->read_at)->not->toBeNull();
});

it('returns default notification preferences', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/notification-preferences')
        ->assertOk()
        ->assertJsonPath('data.comments', true)
        ->assertJsonPath('data.push_enabled', true);
});

it('updates notification preferences', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->patchJson('/api/v1/notification-preferences', [
            'comments' => false,
            'push_enabled' => false,
        ])
        ->assertOk()
        ->assertJsonPath('data.comments', false)
        ->assertJsonPath('data.push_enabled', false);
});

it('registers a device push token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/devices/push-tokens', [
            'token' => 'fcm-test-token-123',
            'platform' => 'android',
        ])
        ->assertCreated()
        ->assertJsonPath('data.token', 'fcm-test-token-123')
        ->assertJsonPath('data.platform', 'android');
});

it('creates a notification when someone comments on a report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $owner = User::factory()->create();
    $commenter = User::factory()->create(['name' => 'Priya']);
    $token = $commenter->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $owner->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    Log::spy();

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/comments", [
            'body' => 'Still there this morning.',
        ])
        ->assertCreated();

    $notification = Notification::query()
        ->where('user_id', $owner->id)
        ->first();

    expect($notification)->not->toBeNull();
    expect($notification->type)->toBe(NotificationType::Comment->value);
    expect($notification->title)->toBe('New comment on your report');

    Log::shouldHaveReceived('info')
        ->with('push.notification', Mockery::type('array'));
});

it('skips notifications when preferences are disabled', function () {
    $user = User::factory()->create();

    NotificationPreference::query()->create([
        'user_id' => $user->id,
        'comments' => false,
    ]);

    $notification = app(NotificationService::class)->notify(
        $user,
        NotificationType::Comment,
        'Should not appear',
    );

    expect($notification)->toBeNull();
    expect(Notification::query()->where('user_id', $user->id)->count())->toBe(0);
});
