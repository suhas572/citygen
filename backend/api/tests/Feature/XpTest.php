<?php

use App\Enums\ReportStatus;
use App\Enums\XpAction;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Models\XpLedgerEntry;
use App\Services\Rewards\XpService;
use Database\Seeders\LevelsSeeder;
use Database\Seeders\ReportCategoriesSeeder;

beforeEach(function () {
    $this->seed(LevelsSeeder::class);
});

it('awards xp when a report is created', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/reports', [
            'category_slug' => 'pothole',
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'media_attached' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('meta.xp_awarded', 10);

    expect(XpLedgerEntry::query()->where('user_id', $user->id)->sum('amount'))->toBe(10);
});

it('awards xp when a verification is submitted', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $owner = User::factory()->create();
    $verifier = User::factory()->create();
    $token = $verifier->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $owner->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/verifications", [
            'response' => 'still_there',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ])
        ->assertCreated()
        ->assertJsonPath('meta.xp_awarded', 5);
});

it('does not double award xp for the same action', function () {
    $user = User::factory()->create();
    $xp = app(XpService::class);

    $first = $xp->award(
        $user,
        XpAction::ReportCreated,
        'report',
        1,
        'report_created:1',
    );
    $second = $xp->award(
        $user,
        XpAction::ReportCreated,
        'report',
        1,
        'report_created:1',
    );

    expect($first?->id)->toBe($second?->id);
    expect(XpLedgerEntry::query()->where('user_id', $user->id)->count())->toBe(1);
});

it('resolves level from total xp', function () {
    $user = User::factory()->create();
    $xp = app(XpService::class);

    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'one');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'two');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'three');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'four');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'five');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'six');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'seven');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'eight');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'nine');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'ten');
    $xp->award($user, XpAction::ReportCreated, idempotencyKey: 'eleven');

    $summary = $xp->levelSummary($user);

    expect($summary['total_xp'])->toBe(110);
    expect($summary['number'])->toBe(2);
    expect($summary['name'])->toBe('Helper');
});

it('returns real impact summary with xp and counts', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    app(XpService::class)->award(
        $user,
        XpAction::ReportCreated,
        'report',
        1,
        'report_created:impact-test',
    );

    $this->withToken($token)
        ->getJson('/api/v1/me/impact')
        ->assertOk()
        ->assertJsonPath('data.reports_count', 1)
        ->assertJsonPath('data.level.total_xp', 10)
        ->assertJsonPath('data.level.name', 'Observer');
});
