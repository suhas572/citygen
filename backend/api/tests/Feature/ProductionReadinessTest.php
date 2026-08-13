<?php

use App\Services\Platform\ProductionReadinessService;

it('reports production readiness checks in local environment', function () {
    $readiness = app(ProductionReadinessService::class);
    $checks = $readiness->checks();

    expect($checks)->not->toBeEmpty();
    expect(collect($checks)->pluck('name')->all())->toContain('app_key', 'database', 'cache');

    $this->artisan('citygen:readiness-check')
        ->assertSuccessful();
});

it('fails readiness when app key is missing', function () {
    config(['app.key' => null]);

    $readiness = app(ProductionReadinessService::class);

    expect($readiness->isReady())->toBeFalse();
});
