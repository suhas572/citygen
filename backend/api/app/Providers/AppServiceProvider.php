<?php

namespace App\Providers;

use App\Contracts\Auth\OtpSender;
use App\Contracts\Auth\SocialIdentityVerifier;
use App\Contracts\Storage\ObjectStorageGateway;
use App\Services\Auth\LogOtpSender;
use App\Services\Auth\SocialIdentityVerifierService;
use App\Services\Storage\LaravelObjectStorageGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ObjectStorageGateway::class, function () {
            $disk = config('citygen.storage.media_disk', 'media');

            return new LaravelObjectStorageGateway($disk);
        });

        $this->app->singleton(OtpSender::class, LogOtpSender::class);
        $this->app->singleton(SocialIdentityVerifier::class, SocialIdentityVerifierService::class);
    }

    public function boot(): void
    {
        RateLimiter::for('auth', function (Request $request) {
            $key = $request->ip().'|'.$request->input('email', $request->input('phone', 'guest'));

            return Limit::perMinute(10)->by($key);
        });
    }
}
