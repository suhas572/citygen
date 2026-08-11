<?php

namespace App\Contracts\Notifications;

use App\Models\User;

interface PushGateway
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function send(User $user, string $title, string $body, array $data = []): void;
}
