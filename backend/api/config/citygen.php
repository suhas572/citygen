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

    'media' => [
        'max_size_kb' => (int) env('CITYGEN_MEDIA_MAX_SIZE_KB', 10240),
        'allowed_mimes' => [
            'photo' => ['image/jpeg', 'image/png', 'image/webp', 'image/heic', 'image/heif'],
            'video' => ['video/mp4', 'video/quicktime'],
            'audio' => ['audio/mpeg', 'audio/mp4', 'audio/aac', 'audio/wav'],
        ],
    ],

    'discovery' => [
        'default_radius_meters' => (int) env('CITYGEN_DISCOVERY_DEFAULT_RADIUS_METERS', 2000),
        'max_radius_meters' => (int) env('CITYGEN_DISCOVERY_MAX_RADIUS_METERS', 10000),
        'max_results' => (int) env('CITYGEN_DISCOVERY_MAX_RESULTS', 100),
    ],

    'comments' => [
        'max_length' => (int) env('CITYGEN_COMMENT_MAX_LENGTH', 1000),
    ],

    'verification' => [
        'community_threshold' => (int) env('CITYGEN_VERIFICATION_COMMUNITY_THRESHOLD', 3),
    ],

    'confidence' => [
        'base' => (int) env('CITYGEN_CONFIDENCE_BASE', 25),
        'media_bonus' => (int) env('CITYGEN_CONFIDENCE_MEDIA_BONUS', 15),
        'verification_bonus' => (int) env('CITYGEN_CONFIDENCE_VERIFICATION_BONUS', 10),
        'verification_cap' => (int) env('CITYGEN_CONFIDENCE_VERIFICATION_CAP', 30),
        'community_verified_bonus' => (int) env('CITYGEN_CONFIDENCE_COMMUNITY_VERIFIED_BONUS', 20),
        'not_there_penalty' => (int) env('CITYGEN_CONFIDENCE_NOT_THERE_PENALTY', 8),
        'max_age_decay' => (int) env('CITYGEN_CONFIDENCE_MAX_AGE_DECAY', 25),
        'discovery_min' => (int) env('CITYGEN_CONFIDENCE_DISCOVERY_MIN', 20),
    ],

    'duplicates' => [
        'radius_meters' => (int) env('CITYGEN_DUPLICATE_RADIUS_METERS', 100),
        'lookback_hours' => (int) env('CITYGEN_DUPLICATE_LOOKBACK_HOURS', 48),
    ],

    'navigation' => [
        'provider' => env('CITYGEN_NAVIGATION_PROVIDER', 'mock'),
        'mapbox_access_token' => env('MAPBOX_ACCESS_TOKEN'),
        'places_limit' => (int) env('CITYGEN_NAVIGATION_PLACES_LIMIT', 10),
        'corridor_width_meters' => (int) env('CITYGEN_NAVIGATION_CORRIDOR_WIDTH_METERS', 80),
        'max_safer_extra_minutes' => (int) env('CITYGEN_NAVIGATION_MAX_SAFER_EXTRA_MINUTES', 10),
        'hazard_lookahead_meters' => (int) env('CITYGEN_NAVIGATION_HAZARD_LOOKAHEAD_METERS', 800),
        'hazard_warning_cooldown_seconds' => (int) env('CITYGEN_NAVIGATION_HAZARD_COOLDOWN_SECONDS', 120),
    ],

    'notifications' => [
        'list_limit' => (int) env('CITYGEN_NOTIFICATIONS_LIST_LIMIT', 50),
    ],

    'xp' => [
        'report_created' => (int) env('CITYGEN_XP_REPORT_CREATED', 10),
        'verification_submitted' => (int) env('CITYGEN_XP_VERIFICATION_SUBMITTED', 5),
        'comment_created' => (int) env('CITYGEN_XP_COMMENT_CREATED', 2),
        'daily_cap' => (int) env('CITYGEN_XP_DAILY_CAP', 200),
    ],

    'leaderboard' => [
        'limit' => (int) env('CITYGEN_LEADERBOARD_LIMIT', 50),
    ],

    'adopt_a_street' => [
        'check_in_cooldown_hours' => (int) env('CITYGEN_ADOPT_CHECK_IN_COOLDOWN_HOURS', 24),
    ],

    'ai' => [
        'category_keywords' => [
            'pothole' => ['pothole', 'hole', 'crack', 'bump', 'road'],
            'flood' => ['flood', 'flooding', 'water', 'drain'],
            'accident' => ['accident', 'crash', 'collision', 'wreck'],
            'garbage' => ['garbage', 'trash', 'litter', 'dump'],
            'streetlight' => ['light', 'lamp', 'dark', 'streetlight'],
            'tree' => ['tree', 'branch', 'fallen', 'obstruction'],
            'construction' => ['construction', 'blocked', 'work zone'],
        ],
        'moderation_terms' => ['spam', 'scam', 'idiot', 'hate'],
    ],

    'reputation' => [
        'reporter_confidence_bonus_max' => (int) env('CITYGEN_REPUTATION_REPORTER_CONFIDENCE_BONUS_MAX', 10),
        'weights' => [
            'report_created' => (int) env('CITYGEN_REPUTATION_WEIGHT_REPORT', 3),
            'verification_submitted' => (int) env('CITYGEN_REPUTATION_WEIGHT_VERIFICATION', 2),
            'helpful_verification' => (int) env('CITYGEN_REPUTATION_WEIGHT_HELPFUL_VERIFICATION', 1),
            'community_verified_report' => (int) env('CITYGEN_REPUTATION_WEIGHT_COMMUNITY_VERIFIED', 5),
            'resolved_report' => (int) env('CITYGEN_REPUTATION_WEIGHT_RESOLVED', 8),
        ],
        'tiers' => [
            'reliable' => (int) env('CITYGEN_REPUTATION_TIER_RELIABLE', 25),
            'trusted' => (int) env('CITYGEN_REPUTATION_TIER_TRUSTED', 50),
            'highly_trusted' => (int) env('CITYGEN_REPUTATION_TIER_HIGHLY_TRUSTED', 75),
        ],
    ],

    'performance' => [
        'categories_cache_minutes' => (int) env('CITYGEN_CATEGORIES_CACHE_MINUTES', 5),
        'discovery_query_cap_multiplier' => (int) env('CITYGEN_DISCOVERY_QUERY_CAP_MULTIPLIER', 5),
        'slow_request_ms' => (int) env('CITYGEN_SLOW_REQUEST_MS', 1500),
    ],

    'security' => [
        'hsts_enabled' => (bool) env('CITYGEN_SECURITY_HSTS_ENABLED', false),
        'hsts_max_age' => (int) env('CITYGEN_SECURITY_HSTS_MAX_AGE', 31536000),
        'rate_limits' => [
            'reports_per_minute' => (int) env('CITYGEN_RATE_LIMIT_REPORTS', 20),
            'verifications_per_minute' => (int) env('CITYGEN_RATE_LIMIT_VERIFICATIONS', 30),
            'media_per_minute' => (int) env('CITYGEN_RATE_LIMIT_MEDIA', 15),
            'writes_per_minute' => (int) env('CITYGEN_RATE_LIMIT_WRITES', 60),
        ],
    ],

];
