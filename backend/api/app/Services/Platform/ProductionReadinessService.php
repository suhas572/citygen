<?php

namespace App\Services\Platform;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

final class ProductionReadinessService
{
    /**
     * @return array<int, array{name: string, status: string, detail?: string}>
     */
    public function checks(): array
    {
        return [
            $this->checkAppKey(),
            $this->checkDebugMode(),
            $this->checkLogLevel(),
            $this->checkDatabase(),
            $this->checkCache(),
            $this->checkQueueConnection(),
            $this->checkMediaDisk(),
        ];
    }

    public function isReady(): bool
    {
        foreach ($this->checks() as $check) {
            if ($check['status'] === 'fail') {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkAppKey(): array
    {
        $key = config('app.key');

        return [
            'name' => 'app_key',
            'status' => $key !== null && $key !== '' ? 'ok' : 'fail',
            'detail' => $key !== null && $key !== '' ? null : 'APP_KEY is not set.',
        ];
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkDebugMode(): array
    {
        if (! app()->environment('production')) {
            return ['name' => 'debug_mode', 'status' => 'ok'];
        }

        $debug = (bool) config('app.debug');

        return [
            'name' => 'debug_mode',
            'status' => $debug ? 'fail' : 'ok',
            'detail' => $debug ? 'APP_DEBUG must be false in production.' : null,
        ];
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkLogLevel(): array
    {
        if (! app()->environment('production')) {
            return ['name' => 'log_level', 'status' => 'ok'];
        }

        $level = strtolower((string) config('logging.channels.stack.level', env('LOG_LEVEL', 'debug')));
        $allowed = in_array($level, ['error', 'warning', 'notice', 'info'], true);

        return [
            'name' => 'log_level',
            'status' => $allowed ? 'ok' : 'warn',
            'detail' => $allowed ? null : 'LOG_LEVEL should not be debug in production.',
        ];
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();

            return ['name' => 'database', 'status' => 'ok'];
        } catch (\Throwable $exception) {
            return [
                'name' => 'database',
                'status' => 'fail',
                'detail' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkCache(): array
    {
        try {
            $key = 'citygen.readiness.cache';
            Cache::put($key, 'ok', now()->addSeconds(5));

            return [
                'name' => 'cache',
                'status' => Cache::get($key) === 'ok' ? 'ok' : 'fail',
            ];
        } catch (\Throwable $exception) {
            return [
                'name' => 'cache',
                'status' => 'fail',
                'detail' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkQueueConnection(): array
    {
        $connection = (string) config('queue.default');

        if ($connection === 'sync') {
            return [
                'name' => 'queue',
                'status' => app()->environment('production') ? 'warn' : 'ok',
                'detail' => app()->environment('production')
                    ? 'QUEUE_CONNECTION should be redis in production.'
                    : null,
            ];
        }

        if ($connection !== 'redis') {
            return ['name' => 'queue', 'status' => 'ok'];
        }

        try {
            Redis::connection()->ping();

            return ['name' => 'queue', 'status' => 'ok'];
        } catch (\Throwable $exception) {
            return [
                'name' => 'queue',
                'status' => 'fail',
                'detail' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @return array{name: string, status: string, detail?: string}
     */
    private function checkMediaDisk(): array
    {
        $disk = (string) config('citygen.storage.media_disk', 'media');

        if (app()->environment('production') && $disk === 'media') {
            return [
                'name' => 'media_disk',
                'status' => 'warn',
                'detail' => 'Use S3-compatible storage (CITYGEN_MEDIA_DISK=s3) in production.',
            ];
        }

        return ['name' => 'media_disk', 'status' => 'ok'];
    }
}
