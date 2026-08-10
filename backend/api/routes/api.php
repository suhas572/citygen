<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\MeController;
use App\Http\Controllers\Api\V1\Auth\OtpController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\SocialAuthController;
use App\Http\Controllers\Api\V1\HealthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', [HealthController::class, 'show'])->name('api.v1.health');

    Route::prefix('auth')->group(function (): void {
        Route::middleware('throttle:auth')->group(function (): void {
            Route::post('/register', RegisterController::class)->name('api.v1.auth.register');
            Route::post('/login', LoginController::class)->name('api.v1.auth.login');
            Route::post('/otp/request', [OtpController::class, 'request'])->name('api.v1.auth.otp.request');
            Route::post('/otp/verify', [OtpController::class, 'verify'])->name('api.v1.auth.otp.verify');
            Route::post('/social/{provider}', SocialAuthController::class)->name('api.v1.auth.social');
        });

        Route::post('/logout', LogoutController::class)
            ->middleware('auth:sanctum')
            ->name('api.v1.auth.logout');
    });

    Route::get('/me', MeController::class)
        ->middleware('auth:sanctum')
        ->name('api.v1.me');
});
