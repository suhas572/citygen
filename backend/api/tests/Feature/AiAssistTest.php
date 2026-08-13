<?php

use App\Models\FeatureFlag;
use App\Models\User;
use App\Services\Platform\FeatureFlagService;
use App\Support\Rbac\AdminRole;
use Database\Seeders\AiSeeder;
use Database\Seeders\FeatureFlagsSeeder;
use Database\Seeders\ReportCategoriesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(ReportCategoriesSeeder::class);
    $this->seed(AiSeeder::class);
    app(FeatureFlagService::class)->forgetCache();
});

it('suggests a report category from description keywords', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/ai/category-suggestion', [
            'description' => 'Large pothole in the middle of the road',
        ])
        ->assertOk()
        ->assertJsonPath('data.suggestion.category_slug', 'pothole')
        ->assertJsonStructure([
            'data' => ['suggestion' => ['confidence', 'explanation']],
        ]);
});

it('rejects ai endpoints when feature flag is off', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    FeatureFlag::query()->where('key', 'ai')->update(['enabled' => false]);
    app(FeatureFlagService::class)->forgetCache();

    $this->withToken($token)
        ->postJson('/api/v1/ai/category-suggestion', [
            'description' => 'pothole on main street',
        ])
        ->assertStatus(422);
});

it('returns ai duplicate risk analysis', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/ai/duplicate-analysis', [
            'category_slug' => 'pothole',
            'latitude' => 37.7749,
            'longitude' => -122.4194,
            'description' => 'same pothole near the corner',
        ])
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['has_duplicates', 'ai_duplicate_risk', 'candidates'],
        ]);
});

it('returns moderation hints for admins', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::MODERATOR);
    $token = $admin->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/admin/ai/moderation-hint', [
            'content' => 'spam link http://bad.example',
            'target_type' => 'comment',
        ])
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['risk_score', 'flags', 'suggestion'],
        ]);
});
