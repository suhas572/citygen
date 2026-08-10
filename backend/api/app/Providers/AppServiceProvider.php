<?php

namespace App\Providers;

use App\Contracts\Storage\ObjectStorageGateway;
use App\Services\Storage\LaravelObjectStorageGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ObjectStorageGateway::class, function () {
            $disk = config('citygen.storage.media_disk', 'media');

            return new LaravelObjectStorageGateway($disk);
        });
    }

    public function boot(): void
    {
        //
    }
}
