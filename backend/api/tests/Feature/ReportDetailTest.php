<?php

use App\Enums\MediaProcessingState;
use App\Enums\ReportStatus;
use App\Enums\ReportVisibility;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportMedia;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;
use Illuminate\Support\Facades\Storage;

it('requires authentication to view report details', function () {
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

    $this->getJson("/api/v1/reports/{$report->uuid}")->assertUnauthorized();
});

it('returns report detail with reporter and ready media', function () {
    Storage::fake('media');
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $viewer = User::factory()->create();
    $token = $viewer->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
        'description' => 'Large pothole near the curb.',
    ]);

    ReportMedia::query()->create([
        'report_id' => $report->id,
        'uploader_id' => $user->id,
        'media_type' => 'photo',
        'storage_disk' => 'media',
        'storage_path' => 'reports/'.$report->uuid.'/photo.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1200,
        'processing_state' => MediaProcessingState::Ready,
        'width' => 640,
        'height' => 480,
    ]);

    $this->withToken($token)
        ->getJson("/api/v1/reports/{$report->uuid}")
        ->assertOk()
        ->assertJsonPath('data.category.slug', 'pothole')
        ->assertJsonPath('data.citizen_status_label', 'Community verified')
        ->assertJsonPath('data.reporter.display_name', $user->name)
        ->assertJsonCount(1, 'data.media')
        ->assertJsonStructure([
            'data' => [
                'uuid',
                'citizen_status_label',
                'reporter' => ['display_name'],
                'media' => [['uuid', 'url', 'media_type']],
            ],
        ]);
});

it('hides non public reports from other citizens', function () {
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
        ->getJson("/api/v1/reports/{$report->uuid}")
        ->assertNotFound();
});

it('allows citizens to stream ready media on public reports', function () {
    Storage::fake('media');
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
    ]);

    $path = 'reports/'.$report->uuid.'/photo.jpg';
    Storage::disk('media')->put($path, 'image-bytes');

    $media = ReportMedia::query()->create([
        'report_id' => $report->id,
        'uploader_id' => $owner->id,
        'media_type' => 'photo',
        'storage_disk' => 'media',
        'storage_path' => $path,
        'mime_type' => 'image/jpeg',
        'size_bytes' => 11,
        'processing_state' => MediaProcessingState::Ready,
    ]);

    $this->withToken($token)
        ->get("/api/v1/reports/{$report->uuid}/media/{$media->uuid}")
        ->assertOk();
});
