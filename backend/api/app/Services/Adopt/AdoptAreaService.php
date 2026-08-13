<?php

namespace App\Services\Adopt;

use App\Enums\AdoptMembershipStatus;
use App\Models\AdoptArea;
use App\Models\AdoptAreaMembership;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Platform\FeatureFlagService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AdoptAreaService
{
    public function __construct(
        private readonly FeatureFlagService $flags,
        private readonly AuditLogService $audit,
    ) {}

    public function assertEnabled(): void
    {
        if (! $this->flags->isEnabled('adopt_a_street')) {
            throw ValidationException::withMessages([
                'adopt_a_street' => ['Adopt-a-Street is not enabled for this city.'],
            ]);
        }
    }

    /**
     * @return Collection<int, AdoptArea>
     */
    public function listAvailable(): Collection
    {
        $this->assertEnabled();

        return AdoptArea::query()
            ->where('is_active', true)
            ->withCount([
                'memberships as active_memberships_count' => fn ($query) => $query
                    ->where('status', AdoptMembershipStatus::Active),
            ])
            ->orderBy('name')
            ->get()
            ->filter(fn (AdoptArea $area): bool => $area->active_memberships_count < $area->max_adopters)
            ->values();
    }

    /**
     * @return Collection<int, AdoptAreaMembership>
     */
    public function listForUser(User $user): Collection
    {
        $this->assertEnabled();

        return AdoptAreaMembership::query()
            ->with('adoptArea')
            ->where('user_id', $user->id)
            ->where('status', AdoptMembershipStatus::Active)
            ->latest('adopted_at')
            ->get();
    }

    public function adopt(User $user, AdoptArea $area): AdoptAreaMembership
    {
        $this->assertEnabled();

        if (! $area->is_active) {
            throw ValidationException::withMessages([
                'area' => ['This area is not available for adoption.'],
            ]);
        }

        $activeMembership = AdoptAreaMembership::query()
            ->where('user_id', $user->id)
            ->where('adopt_area_id', $area->id)
            ->where('status', AdoptMembershipStatus::Active)
            ->exists();

        if ($activeMembership) {
            throw ValidationException::withMessages([
                'area' => ['You already steward this area.'],
            ]);
        }

        $activeCount = AdoptAreaMembership::query()
            ->where('adopt_area_id', $area->id)
            ->where('status', AdoptMembershipStatus::Active)
            ->count();

        if ($activeCount >= $area->max_adopters) {
            throw ValidationException::withMessages([
                'area' => ['This area has reached its steward limit.'],
            ]);
        }

        return DB::transaction(function () use ($user, $area): AdoptAreaMembership {
            $membership = AdoptAreaMembership::query()->create([
                'adopt_area_id' => $area->id,
                'user_id' => $user->id,
                'status' => AdoptMembershipStatus::Active,
                'adopted_at' => now(),
            ]);

            $this->audit->record(
                'adopt_area.adopted',
                AdoptAreaMembership::class,
                (string) $membership->id,
                after: [
                    'user_id' => $user->id,
                    'adopt_area_id' => $area->id,
                ],
                actor: $user,
            );

            return $membership->load('adoptArea');
        });
    }

    public function checkIn(
        User $user,
        AdoptAreaMembership $membership,
        float $latitude,
        float $longitude,
    ): AdoptAreaMembership {
        $this->assertEnabled();
        $this->assertMembershipOwner($user, $membership);

        if ($membership->status !== AdoptMembershipStatus::Active) {
            throw ValidationException::withMessages([
                'membership' => ['Only active stewardship can be checked in.'],
            ]);
        }

        $area = $membership->adoptArea;

        if ($area === null || ! $area->is_active) {
            throw ValidationException::withMessages([
                'area' => ['This stewardship area is no longer active.'],
            ]);
        }

        $distance = $this->distanceMeters(
            $latitude,
            $longitude,
            $area->center_latitude,
            $area->center_longitude,
        );

        if ($distance > $area->radius_meters) {
            throw ValidationException::withMessages([
                'location' => ['You must be inside the stewardship area to check in.'],
            ]);
        }

        $cooldownHours = (int) config('citygen.adopt_a_street.check_in_cooldown_hours', 24);

        if (
            $membership->last_check_in_at !== null
            && $membership->last_check_in_at->greaterThan(now()->subHours($cooldownHours))
        ) {
            throw ValidationException::withMessages([
                'check_in' => ['You can check in again after the cooldown period.'],
            ]);
        }

        $membership->update(['last_check_in_at' => now()]);

        $this->audit->record(
            'adopt_area.checked_in',
            AdoptAreaMembership::class,
            (string) $membership->id,
            after: [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'distance_meters' => round($distance, 1),
            ],
            actor: $user,
        );

        return $membership->fresh('adoptArea');
    }

    public function abandon(User $user, AdoptAreaMembership $membership): AdoptAreaMembership
    {
        $this->assertEnabled();
        $this->assertMembershipOwner($user, $membership);

        if ($membership->status !== AdoptMembershipStatus::Active) {
            throw ValidationException::withMessages([
                'membership' => ['This stewardship is not active.'],
            ]);
        }

        $membership->update([
            'status' => AdoptMembershipStatus::Abandoned,
            'abandoned_at' => now(),
        ]);

        $this->audit->record(
            'adopt_area.abandoned',
            AdoptAreaMembership::class,
            (string) $membership->id,
            actor: $user,
        );

        return $membership->fresh('adoptArea');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createArea(array $attributes): AdoptArea
    {
        return AdoptArea::query()->create([
            'name' => trim((string) $attributes['name']),
            'description' => isset($attributes['description'])
                ? trim((string) $attributes['description'])
                : null,
            'center_latitude' => (float) $attributes['center_latitude'],
            'center_longitude' => (float) $attributes['center_longitude'],
            'radius_meters' => (int) ($attributes['radius_meters'] ?? 500),
            'municipality_id' => $attributes['municipality_id'] ?? null,
            'max_adopters' => (int) ($attributes['max_adopters'] ?? 10),
            'is_active' => (bool) ($attributes['is_active'] ?? true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateArea(AdoptArea $area, array $attributes): AdoptArea
    {
        $area->update([
            'name' => isset($attributes['name']) ? trim((string) $attributes['name']) : $area->name,
            'description' => array_key_exists('description', $attributes)
                ? ($attributes['description'] !== null ? trim((string) $attributes['description']) : null)
                : $area->description,
            'center_latitude' => isset($attributes['center_latitude'])
                ? (float) $attributes['center_latitude']
                : $area->center_latitude,
            'center_longitude' => isset($attributes['center_longitude'])
                ? (float) $attributes['center_longitude']
                : $area->center_longitude,
            'radius_meters' => isset($attributes['radius_meters'])
                ? (int) $attributes['radius_meters']
                : $area->radius_meters,
            'max_adopters' => isset($attributes['max_adopters'])
                ? (int) $attributes['max_adopters']
                : $area->max_adopters,
            'is_active' => isset($attributes['is_active'])
                ? (bool) $attributes['is_active']
                : $area->is_active,
        ]);

        return $area->fresh();
    }

    /**
     * @return Collection<int, AdoptArea>
     */
    public function listAllAreas(): Collection
    {
        return AdoptArea::query()
            ->withCount([
                'memberships as active_memberships_count' => fn ($query) => $query
                    ->where('status', AdoptMembershipStatus::Active),
            ])
            ->orderBy('name')
            ->get();
    }

    private function assertMembershipOwner(User $user, AdoptAreaMembership $membership): void
    {
        if ($membership->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'membership' => ['You can only manage your own stewardship.'],
            ]);
        }
    }

    private function distanceMeters(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2,
    ): float {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
