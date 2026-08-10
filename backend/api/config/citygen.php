<?php

return [

    'api' => [
        'version' => 'v1',
        'prefix' => 'api/v1',
    ],

    'storage' => [
        'media_disk' => env('CITYGEN_MEDIA_DISK', 'media'),
    ],

    'queue' => [
        'default_connection' => env('QUEUE_CONNECTION', 'redis'),
    ],

    'auth' => [
        'otp_ttl_minutes' => (int) env('CITYGEN_OTP_TTL_MINUTES', 10),
        'otp_max_attempts' => (int) env('CITYGEN_OTP_MAX_ATTEMPTS', 5),
        'google_client_id' => env('GOOGLE_CLIENT_ID'),
        'apple_client_id' => env('APPLE_CLIENT_ID'),
    ],

    'admin' => [
        'guard' => 'admin',
        'super_admin_email' => env('CITYGEN_SUPER_ADMIN_EMAIL'),
        'super_admin_password' => env('CITYGEN_SUPER_ADMIN_PASSWORD'),
    ],

];
