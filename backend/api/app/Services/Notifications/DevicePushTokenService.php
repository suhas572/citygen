<?php

namespace App\Services\Notifications;

use App\Models\DevicePushToken;
use App\Models\User;

final class DevicePushTokenService
{
    public function register(User $user, string $token, string $platform): DevicePushToken
    {
        return DevicePushToken::query()->updateOrCreate(
            ['token' => $token],
            [
                'user_id' => $user->id,
                'platform' => $platform,
                'last_seen_at' => now(),
            ],
        );
    }
}
