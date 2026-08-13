<?php

namespace App\Services\Platform;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class PlatformHealthService
{
    /**
     * @return array<string, mixed>
     */
    public function snapshot(): array
    {
        return [
            'status' => $this->overallStatus(),
            'service' => 'citygen-api',
            'version' => 'v1',
            'environment' => app()->environment(),
            'checks' => [
                'database' => $this->databaseCheck(),
                'cache' => $this->cacheCheck(),
            ],
        ];
    }

    private function overallStatus(): string
    {
        $checks = [
            $this->databaseCheck(),
            $this->cacheCheck(),
        ];

        return in_array('fail', $checks, true) ? 'degraded' : 'ok';
    }

    private function databaseCheck(): string
    {
        try {
            DB::connection()->getPdo();

            return 'ok';
        } catch (\Throwable) {
            return 'fail';
        }
    }

    private function cacheCheck(): string
    {
        try {
            $key = 'citygen.health_probe';
            Cache::put($key, 'ok', now()->addSeconds(10));

            return Cache::get($key) === 'ok' ? 'ok' : 'fail';
        } catch (\Throwable) {
            return 'fail';
        }
    }
}
