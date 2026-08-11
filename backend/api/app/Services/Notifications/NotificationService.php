<?php

namespace App\Services\Notifications;

use App\Contracts\Notifications\PushGateway;
use App\Enums\NotificationType;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;

final class NotificationService
{
    public function __construct(
        private readonly NotificationPreferenceService $preferences,
        private readonly PushGateway $pushGateway,
    ) {}

    /**
     * @return Collection<int, Notification>
     */
    public function list(User $user, bool $unreadOnly = false): Collection
    {
        return Notification::query()
            ->where('user_id', $user->id)
            ->when($unreadOnly, fn ($query) => $query->whereNull('read_at'))
            ->latest()
            ->limit((int) config('citygen.notifications.list_limit', 50))
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function notify(
        User $user,
        NotificationType $type,
        string $title,
        ?string $body = null,
        array $data = [],
    ): ?Notification {
        if (! $this->preferences->allows($user, $type)) {
            return null;
        }

        $notification = Notification::query()->create([
            'user_id' => $user->id,
            'type' => $type->value,
            'title' => $title,
            'body' => $body,
            'data' => $data === [] ? null : $data,
        ]);

        $preferences = $this->preferences->forUser($user);

        if ($preferences->push_enabled) {
            $this->pushGateway->send($user, $title, $body ?? '', $data);
        }

        return $notification;
    }

    /**
     * @param  list<string>|null  $uuids
     */
    public function markRead(User $user, ?array $uuids = null): int
    {
        $query = Notification::query()
            ->where('user_id', $user->id)
            ->whereNull('read_at');

        if ($uuids !== null && $uuids !== []) {
            $query->whereIn('uuid', $uuids);
        }

        return $query->update(['read_at' => now()]);
    }

    public function unreadCount(User $user): int
    {
        return Notification::query()
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();
    }
}
