<?php

use App\Contracts\Storage\ObjectStorageGateway;
use App\Jobs\HeartbeatJob;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

it('returns versioned api health payload', function () {
    $response = $this->getJson('/api/v1/health');

    $response
        ->assertOk()
        ->assertJsonPath('data.status', 'ok')
        ->assertJsonPath('data.service', 'citygen-api')
        ->assertJsonPath('data.version', 'v1')
        ->assertJsonStructure(['data' => ['checks' => ['database', 'cache']]])
        ->assertHeader('X-Request-Id')
        ->assertHeader('X-Response-Time-Ms');
});

it('returns api error envelope for unknown routes', function () {
    $response = $this->getJson('/api/v1/unknown-endpoint');

    $response
        ->assertNotFound()
        ->assertJsonStructure(['message', 'code']);
});

it('creates app settings with public uuid', function () {
    $setting = AppSetting::query()->create([
        'key' => 'feature.flags',
        'group' => 'platform',
        'value' => ['navigation' => true],
        'value_type' => 'json',
        'is_public' => true,
    ]);

    expect($setting->uuid)->not->toBeEmpty();
    $this->assertDatabaseHas('app_settings', ['key' => 'feature.flags']);
});

it('stores media via object storage gateway', function () {
    Storage::fake('media');

    $gateway = app(ObjectStorageGateway::class);
    $gateway->put('reports/test.jpg', 'binary');

    Storage::disk('media')->assertExists('reports/test.jpg');
});

it('dispatches heartbeat job from artisan command', function () {
    Queue::fake();

    $this->artisan('citygen:heartbeat')->assertSuccessful();

    Queue::assertPushed(HeartbeatJob::class);
});
