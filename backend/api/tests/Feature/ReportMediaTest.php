<?php

use App\Enums\MediaProcessingState;
use App\Enums\ReportStatus;
use App\Jobs\ProcessReportMediaJob;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportMedia;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

it('uploads photo media for an owned report', function () {
    Storage::fake('media');
    Queue::fake();

    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $file = UploadedFile::fake()->image('pothole.jpg', 800, 600);

    $response = $this->withToken($token)->post(
        "/api/v1/reports/{$report->uuid}/media",
        ['file' => $file],
        ['Accept' => 'application/json'],
    );

    $response
        ->assertCreated()
        ->assertJsonPath('data.media_type', 'photo')
        ->assertJsonPath('data.processing_state', 'pending')
        ->assertJsonStructure(['data' => ['uuid', 'mime_type', 'size_bytes']]);

    $this->assertDatabaseHas('report_media', [
        'report_id' => $report->id,
        'uploader_id' => $user->id,
        'media_type' => 'photo',
    ]);

    expect(Storage::disk('media')->files('reports/'.$report->uuid))->not->toBeEmpty();

    Queue::assertPushed(ProcessReportMediaJob::class);
});

it('rejects media upload from non owners', function () {
    Storage::fake('media');

    $this->seed(ReportCategoriesSeeder::class);

    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = $other->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $owner->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)->post(
        "/api/v1/reports/{$report->uuid}/media",
        ['file' => UploadedFile::fake()->image('photo.jpg')],
        ['Accept' => 'application/json'],
    )->assertUnprocessable();
});

it('rejects invalid media mime types', function () {
    Storage::fake('media');

    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)->post(
        "/api/v1/reports/{$report->uuid}/media",
        ['file' => UploadedFile::fake()->create('notes.txt', 100, 'text/plain')],
        ['Accept' => 'application/json'],
    )->assertUnprocessable();
});

it('processes uploaded photo media to ready state', function () {
    Storage::fake('media');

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

    $file = UploadedFile::fake()->image('pothole.jpg', 640, 480);
    $path = 'reports/'.$report->uuid.'/test.jpg';
    Storage::disk('media')->put($path, $file->get());

    $media = ReportMedia::query()->create([
        'report_id' => $report->id,
        'uploader_id' => $user->id,
        'media_type' => 'photo',
        'storage_disk' => 'media',
        'storage_path' => $path,
        'mime_type' => 'image/jpeg',
        'size_bytes' => $file->getSize(),
        'processing_state' => MediaProcessingState::Pending,
    ]);

    (new ProcessReportMediaJob($media->id))->handle();

    $media->refresh();

    expect($media->processing_state)->toBe(MediaProcessingState::Ready);
    expect($media->width)->toBe(640);
    expect($media->height)->toBe(480);
});

it('lists media for an owned report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    ReportMedia::query()->create([
        'report_id' => $report->id,
        'uploader_id' => $user->id,
        'media_type' => 'photo',
        'storage_disk' => 'media',
        'storage_path' => 'reports/'.$report->uuid.'/a.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1000,
        'processing_state' => MediaProcessingState::Ready,
    ]);

    $this->withToken($token)
        ->getJson("/api/v1/reports/{$report->uuid}/media")
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
