<?php

namespace App\Services\Notifications;

use App\Contracts\Notifications\PushGateway;
use App\Models\User;
use Illuminate\Support\Facades\Log;

final class LogPushGateway implements PushGateway
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function send(User $user, string $title, string $body, array $data = []): void
    {
        Log::info('push.notification', [
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }
}
