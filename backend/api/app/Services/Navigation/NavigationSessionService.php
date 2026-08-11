<?php

namespace App\Services\Navigation;

use App\Models\NavigationSession;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class NavigationSessionService
{
    /**
     * @param  array{
     *     destination_name: string,
     *     destination_latitude: float,
     *     destination_longitude: float,
     *     route_id: string,
     *     route_label: string,
     *     duration_minutes: int,
     *     distance_km: float
     * }  $payload
     */
    public function start(User $user, array $payload): NavigationSession
    {
        $this->endActiveSessions($user);

        return NavigationSession::query()->create([
            'user_id' => $user->id,
            'destination_name' => $payload['destination_name'],
            'destination_latitude' => $payload['destination_latitude'],
            'destination_longitude' => $payload['destination_longitude'],
            'route_id' => $payload['route_id'],
            'route_label' => $payload['route_label'],
            'duration_minutes_estimate' => $payload['duration_minutes'],
            'distance_km_estimate' => $payload['distance_km'],
            'status' => 'active',
            'started_at' => now(),
        ]);
    }

    public function end(User $user, NavigationSession $session, string $status): NavigationSession
    {
        if ($session->user_id !== $user->id) {
            abort(404);
        }

        if (! $session->isActive()) {
            throw ValidationException::withMessages([
                'session' => ['This navigation session is already finished.'],
            ]);
        }

        if (! in_array($status, ['completed', 'cancelled'], true)) {
            throw ValidationException::withMessages([
                'status' => ['Invalid navigation session status.'],
            ]);
        }

        $session->update([
            'status' => $status,
            'ended_at' => now(),
        ]);

        return $session->fresh();
    }

    private function endActiveSessions(User $user): void
    {
        NavigationSession::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->update([
                'status' => 'cancelled',
                'ended_at' => now(),
            ]);
    }
}
