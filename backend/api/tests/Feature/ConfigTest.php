<?php

use App\Models\FeatureFlag;
use App\Services\Platform\AppSettingsService;
use App\Services\Platform\ConfigDeliveryService;
use App\Services\Platform\FeatureFlagService;
use Database\Seeders\AppSettingsSeeder;
use Database\Seeders\FeatureFlagsSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(AppSettingsSeeder::class);
});

it('returns public app config without authentication', function () {
    $this->getJson('/api/v1/config')
        ->assertOk()
        ->assertJsonPath('data.version', '1')
        ->assertJsonPath('data.feature_flags.comments', true)
        ->assertJsonPath('data.feature_flags.sos', false)
        ->assertJsonStructure([
            'data' => [
                'version',
                'feature_flags',
                'navigation',
                'rewards',
                'platform',
            ],
        ]);
});

it('reflects disabled feature flags in public config', function () {
    FeatureFlag::query()
        ->where('key', 'comments')
        ->update(['enabled' => false]);

    app(FeatureFlagService::class)->forgetCache();
    app(ConfigDeliveryService::class);
    Cache::forget('citygen.public_config');

    $this->getJson('/api/v1/config')
        ->assertOk()
        ->assertJsonPath('data.feature_flags.comments', false);
});

it('includes navigation policy from app settings', function () {
    $this->getJson('/api/v1/config')
        ->assertOk()
        ->assertJsonPath('data.navigation.corridor_width_meters', 80)
        ->assertJsonPath('data.platform.comment_max_length', 1000);
});

it('seeds default feature flags', function () {
    expect(FeatureFlag::query()->count())->toBeGreaterThanOrEqual(10);

    $this->assertDatabaseHas('feature_flags', [
        'key' => 'navigation',
        'enabled' => true,
    ]);
});

it('allows super admin to manage settings via service', function () {
    $service = app(AppSettingsService::class);

    $setting = $service->upsert(
        'test.setting',
        ['value' => 42],
        group: 'general',
        isPublic: true,
    );

    expect($setting->key)->toBe('test.setting');
    expect($service->get('test.setting'))->toBe(['value' => 42]);
});
