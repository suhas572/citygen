<?php

use App\Enums\ReportStatus;
use App\Enums\ReportVisibility;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportComment;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;

it('requires authentication to list report comments', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->getJson("/api/v1/reports/{$report->uuid}/comments")->assertUnauthorized();
});

it('lists comments for a visible report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $author = User::factory()->create(['name' => 'Asha K.']);
    $viewer = User::factory()->create();
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $author->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    ReportComment::query()->create([
        'report_id' => $report->id,
        'author_id' => $author->id,
        'body' => 'Still there this morning.',
    ]);

    $this->withToken($token)
        ->getJson("/api/v1/reports/{$report->uuid}/comments")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.body', 'Still there this morning.')
        ->assertJsonPath('data.0.author.display_name', 'Asha K.');
});

it('creates a comment on a visible report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $author = User::factory()->create();
    $viewer = User::factory()->create(['name' => 'Priya']);
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $author->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/comments", [
            'body' => 'Thanks for reporting this.',
        ])
        ->assertCreated()
        ->assertJsonPath('data.body', 'Thanks for reporting this.')
        ->assertJsonPath('data.author.display_name', 'Priya');

    $this->assertDatabaseHas('report_comments', [
        'report_id' => $report->id,
        'author_id' => $viewer->id,
        'body' => 'Thanks for reporting this.',
    ]);
});

it('includes comments on report detail payload', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $author = User::factory()->create();
    $viewer = User::factory()->create();
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $author->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    ReportComment::query()->create([
        'report_id' => $report->id,
        'author_id' => $author->id,
        'body' => 'Large hole in the left lane.',
    ]);

    $this->withToken($token)
        ->getJson("/api/v1/reports/{$report->uuid}")
        ->assertOk()
        ->assertJsonCount(1, 'data.comments');
});

it('allows authors to update and soft delete their comments', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $author = User::factory()->create();
    $token = $author->createToken('test')->plainTextToken;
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
        'body' => 'Original text',
    ]);

    $this->withToken($token)
        ->patchJson("/api/v1/comments/{$comment->uuid}", [
            'body' => 'Updated text',
        ])
        ->assertOk()
        ->assertJsonPath('data.body', 'Updated text');

    $this->withToken($token)
        ->deleteJson("/api/v1/comments/{$comment->uuid}")
        ->assertNoContent();

    $this->assertSoftDeleted('report_comments', ['id' => $comment->id]);
});

it('rejects comment changes from other users', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $author = User::factory()->create();
    $other = User::factory()->create();
    $token = $other->createToken('test')->plainTextToken;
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
        'body' => 'Original text',
    ]);

    $this->withToken($token)
        ->patchJson("/api/v1/comments/{$comment->uuid}", [
            'body' => 'Hijacked',
        ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'validation_error');
});

it('blocks comments on hidden reports for non owners', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $owner->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'visibility' => ReportVisibility::Hidden,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/comments", [
            'body' => 'Should not work',
        ])
        ->assertNotFound();
});
