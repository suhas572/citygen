<?php

namespace App\Services\Sos;

use App\Enums\NotificationType;
use App\Enums\SosEventStatus;
use App\Enums\SosEventType;
use App\Models\SosConfig;
use App\Models\SosEvent;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Notifications\NotificationService;
use App\Services\Platform\FeatureFlagService;
use App\Support\Rbac\AdminRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SosService
{
    public function __construct(
        private readonly FeatureFlagService $flags,
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications,
    ) {}

    public function assertEnabled(): void
    {
        if (! $this->flags->isEnabled('sos')) {
            throw ValidationException::withMessages([
                'sos' => ['SOS is not enabled for this city.'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function publicConfig(): ?array
    {
        if (! $this->flags->isEnabled('sos')) {
            return null;
        }

        $config = $this->activeConfig();

        if ($config === null || ! $config->is_active) {
            return null;
        }

        return [
            'disclaimer' => $config->disclaimer,
            'emergency_numbers' => $config->emergency_numbers,
            'enabled_types' => $config->enabled_types,
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createEvent(User $user, array $attributes): SosEvent
    {
        $this->assertEnabled();
        $config = $this->activeConfig();

        if ($config === null || ! $config->is_active) {
            throw ValidationException::withMessages([
                'sos' => ['SOS is temporarily unavailable.'],
            ]);
        }

        $type = SosEventType::from($attributes['sos_type']);
        $enabledTypes = $config->enabled_types ?? [];

        if ($enabledTypes !== [] && ! in_array($type->value, $enabledTypes, true)) {
            throw ValidationException::withMessages([
                'sos_type' => ['This SOS type is not enabled.'],
            ]);
        }

        $activeExists = SosEvent::query()
            ->where('user_id', $user->id)
            ->where('status', SosEventStatus::Active)
            ->exists();

        if ($activeExists) {
            throw ValidationException::withMessages([
                'sos' => ['You already have an active SOS alert.'],
            ]);
        }

        return DB::transaction(function () use ($user, $attributes, $type): SosEvent {
            $event = SosEvent::query()->create([
                'user_id' => $user->id,
                'sos_type' => $type,
                'status' => SosEventStatus::Active,
                'latitude' => (float) $attributes['latitude'],
                'longitude' => (float) $attributes['longitude'],
                'location_accuracy' => $attributes['location_accuracy'] ?? null,
                'description' => isset($attributes['description'])
                    ? trim((string) $attributes['description'])
                    : null,
            ]);

            $this->audit->record(
                'sos.created',
                SosEvent::class,
                (string) $event->id,
                after: [
                    'user_id' => $user->id,
                    'sos_type' => $type->value,
                    'latitude' => $event->latitude,
                    'longitude' => $event->longitude,
                ],
                actor: $user,
            );

            $this->notifyOperators($event);

            return $event;
        });
    }

    /**
     * @return Collection<int, SosEvent>
     */
    public function listForUser(User $user): Collection
    {
        return SosEvent::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(20)
            ->get();
    }

    /**
     * @return Collection<int, SosEvent>
     */
    public function listActive(): Collection
    {
        return SosEvent::query()
            ->with('user')
            ->where('status', SosEventStatus::Active)
            ->latest()
            ->get();
    }

    public function acknowledge(User $actor, SosEvent $event): SosEvent
    {
        if ($event->status !== SosEventStatus::Active) {
            throw ValidationException::withMessages([
                'status' => ['Only active SOS events can be acknowledged.'],
            ]);
        }

        $event->update([
            'status' => SosEventStatus::Acknowledged,
            'acknowledged_by_id' => $actor->id,
            'acknowledged_at' => now(),
        ]);

        $this->audit->record(
            'sos.acknowledged',
            SosEvent::class,
            (string) $event->id,
            actor: $actor,
        );

        $this->notifications->notify(
            $event->user,
            NotificationType::SystemAnnouncement,
            'SOS acknowledged',
            'Your emergency alert has been acknowledged by responders.',
            ['sos_event_uuid' => $event->uuid],
        );

        return $event->fresh(['user', 'acknowledgedBy']);
    }

    public function close(User $actor, SosEvent $event, ?string $notes = null): SosEvent
    {
        if ($event->status === SosEventStatus::Closed) {
            throw ValidationException::withMessages([
                'status' => ['SOS event is already closed.'],
            ]);
        }

        $event->update([
            'status' => SosEventStatus::Closed,
            'closed_at' => now(),
            'description' => $notes !== null
                ? trim($notes)
                : $event->description,
        ]);

        $this->audit->record(
            'sos.closed',
            SosEvent::class,
            (string) $event->id,
            actor: $actor,
        );

        return $event->fresh(['user', 'acknowledgedBy']);
    }

    private function activeConfig(): ?SosConfig
    {
        return SosConfig::query()->where('key', 'default')->first();
    }

    private function notifyOperators(SosEvent $event): void
    {
        $event->loadMissing('user');

        $operators = User::query()
            ->whereHas('roles', fn ($query) => $query
                ->whereIn('name', [
                    AdminRole::GOVERNMENT_ADMIN,
                    AdminRole::ADMIN,
                    AdminRole::SUPER_ADMIN,
                ])
                ->where('guard_name', 'admin'))
            ->get();

        foreach ($operators as $operator) {
            $this->notifications->notify(
                $operator,
                NotificationType::SystemAnnouncement,
                'SOS alert',
                "New {$event->sos_type->value} SOS from {$event->user?->name}",
                ['sos_event_uuid' => $event->uuid],
            );
        }
    }
}
