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

];
