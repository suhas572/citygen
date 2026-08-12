<?php

use App\Enums\ContentFlagStatus;
use App\Enums\MediaModerationState;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportComment;
use App\Models\ReportMedia;
use App\Models\User;
use App\Support\Rbac\AdminPermission;
use App\Support\Rbac\AdminRole;
use Database\Seeders\ReportCategoriesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(ReportCategoriesSeeder::class);
});

it('requires authentication to flag content', function () {
    $this->postJson('/api/v1/flags', [
        'target_type' => 'report_comment',
        'target_uuid' => (string) \Illuminate\Support\Str::uuid(),
        'reason' => 'spam',
    ])->assertUnauthorized();
});

it('lets citizens flag a comment and marks it flagged', function () {
    $author = User::factory()->create();
    $reporter = User::factory()->create();
    $token = $reporter->createToken('test')->plainTextToken;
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
        'body' => 'Spammy comment',
        'moderation_state' => MediaModerationState::Pending,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/flags', [
            'target_type' => 'report_comment',
            'target_uuid' => $comment->uuid,
            'reason' => 'spam',
            'details' => 'Looks like advertising',
        ])
        ->assertCreated()
        ->assertJsonPath('data.reason', 'spam')
        ->assertJsonPath('data.status', 'open');

    expect($comment->fresh()->moderation_state)->toBe(MediaModerationState::Flagged);

    $this->assertDatabaseHas('content_flags', [
        'reporter_id' => $reporter->id,
        'target_type' => 'report_comment',
        'target_id' => $comment->id,
        'status' => ContentFlagStatus::Open->value,
    ]);
});

it('hides flagged comments from report detail', function () {
    $viewer = User::factory()->create();
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $viewer->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    ReportComment::query()->create([
        'report_id' => $report->id,
        'author_id' => $viewer->id,
        'body' => 'Visible comment',
        'moderation_state' => MediaModerationState::Approved,
    ]);

    ReportComment::query()->create([
        'report_id' => $report->id,
        'author_id' => $viewer->id,
        'body' => 'Hidden comment',
        'moderation_state' => MediaModerationState::Flagged,
    ]);

    $this->withToken($token)
        ->getJson("/api/v1/reports/{$report->uuid}")
        ->assertOk()
        ->assertJsonCount(1, 'data.comments')
        ->assertJsonPath('data.comments.0.body', 'Visible comment');
});

it('denies moderation queue access to citizens', function () {
    $citizen = User::factory()->create();
    $token = $citizen->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/admin/moderation/summary')
        ->assertForbidden();
});

it('lets moderators approve flagged media', function () {
    $moderator = User::factory()->create();
    $moderator->assignAdminRole(AdminRole::MODERATOR);
    $token = $moderator->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $moderator->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $media = ReportMedia::query()->create([
        'report_id' => $report->id,
        'uploader_id' => $moderator->id,
        'media_type' => 'photo',
        'storage_disk' => 'media',
        'storage_path' => 'test.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1024,
        'processing_state' => 'ready',
        'moderation_state' => MediaModerationState::Flagged,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/moderation/media/{$media->uuid}", [
            'decision' => 'approve',
        ])
        ->assertOk()
        ->assertJsonPath('data.moderation_state', 'approved');

    expect($media->fresh()->moderation_state)->toBe(MediaModerationState::Approved);

    $this->assertDatabaseHas('audit_logs', [
        'actor_id' => $moderator->id,
        'action' => 'moderation.media.approve',
    ]);
});

it('lets moderators merge duplicate reports with audit trail', function () {
    $moderator = User::factory()->create();
    $moderator->assignAdminRole(AdminRole::MODERATOR);
    $token = $moderator->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $primary = Report::query()->create([
        'reporter_id' => $moderator->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $duplicate = Report::query()->create([
        'reporter_id' => $moderator->id,
        'report_category_id' => $category->id,
        'severity' => 'medium',
        'latitude' => 12.9717,
        'longitude' => 77.5947,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/admin/reports/merge-duplicates', [
            'primary_report_uuid' => $primary->uuid,
            'duplicate_report_uuid' => $duplicate->uuid,
        ])
        ->assertCreated()
        ->assertJsonPath('data.source', 'admin');

    $this->assertDatabaseHas('report_duplicates', [
        'primary_report_id' => $primary->id,
        'duplicate_report_id' => $duplicate->id,
        'source' => 'admin',
    ]);

    $this->assertDatabaseHas('audit_logs', [
        'actor_id' => $moderator->id,
        'action' => 'report.duplicate.merged',
    ]);
});

it('returns moderation queue summary for moderators', function () {
    $moderator = User::factory()->create();
    $moderator->assignAdminRole(AdminRole::MODERATOR);
    $token = $moderator->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/admin/moderation/summary')
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['media', 'comments', 'flags'],
        ]);
});
