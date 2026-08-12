<?php

namespace App\Services\Government;

use App\Enums\GovOrganizationStatus;
use App\Enums\GovOrganizationType;
use App\Models\GovOrganization;
use App\Models\Municipality;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class GovOrganizationService
{
    public function __construct(
        private readonly AuditLogService $audit,
    ) {}

    /**
     * @return Collection<int, GovOrganization>
     */
    public function listActive(): Collection
    {
        return GovOrganization::query()
            ->with('municipalities')
            ->where('status', GovOrganizationStatus::Active)
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createOrganization(User $actor, array $attributes): GovOrganization
    {
        return DB::transaction(function () use ($actor, $attributes): GovOrganization {
            $organization = GovOrganization::query()->create([
                'name' => trim((string) $attributes['name']),
                'slug' => $this->uniqueOrgSlug((string) ($attributes['slug'] ?? $attributes['name'])),
                'org_type' => $attributes['org_type'] ?? GovOrganizationType::Municipal->value,
                'status' => GovOrganizationStatus::Active,
                'contact_email' => $attributes['contact_email'] ?? null,
                'contact_phone' => $attributes['contact_phone'] ?? null,
                'website' => $attributes['website'] ?? null,
                'description' => $attributes['description'] ?? null,
            ]);

            $this->audit->record(
                'gov_organization.created',
                GovOrganization::class,
                (string) $organization->id,
                after: $this->orgSnapshot($organization),
                context: ['slug' => $organization->slug],
                actor: $actor,
            );

            return $organization;
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateOrganization(
        User $actor,
        GovOrganization $organization,
        array $attributes,
    ): GovOrganization {
        return DB::transaction(function () use ($actor, $organization, $attributes): GovOrganization {
            $before = $this->orgSnapshot($organization);

            $organization->fill([
                'name' => trim((string) $attributes['name']),
                'org_type' => $attributes['org_type'] ?? $organization->org_type?->value,
                'contact_email' => $attributes['contact_email'] ?? $organization->contact_email,
                'contact_phone' => $attributes['contact_phone'] ?? $organization->contact_phone,
                'website' => $attributes['website'] ?? $organization->website,
                'description' => $attributes['description'] ?? $organization->description,
            ]);

            if (isset($attributes['slug']) && $attributes['slug'] !== $organization->slug) {
                $organization->slug = $this->uniqueOrgSlug((string) $attributes['slug'], $organization->id);
            }

            $organization->save();

            $this->audit->record(
                'gov_organization.updated',
                GovOrganization::class,
                (string) $organization->id,
                before: $before,
                after: $this->orgSnapshot($organization->fresh()),
                context: ['slug' => $organization->slug],
                actor: $actor,
            );

            return $organization->fresh();
        });
    }

    public function archiveOrganization(User $actor, GovOrganization $organization): GovOrganization
    {
        if ($organization->status === GovOrganizationStatus::Archived) {
            throw ValidationException::withMessages([
                'status' => ['Organization is already archived.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $organization): GovOrganization {
            $before = $this->orgSnapshot($organization);

            $organization->update(['status' => GovOrganizationStatus::Archived]);
            Municipality::query()
                ->where('gov_organization_id', $organization->id)
                ->update(['status' => GovOrganizationStatus::Archived]);

            $this->audit->record(
                'gov_organization.archived',
                GovOrganization::class,
                (string) $organization->id,
                before: $before,
                after: $this->orgSnapshot($organization->fresh()),
                actor: $actor,
            );

            return $organization->fresh();
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createMunicipality(
        User $actor,
        GovOrganization $organization,
        array $attributes,
    ): Municipality {
        if (! $organization->isActive()) {
            throw ValidationException::withMessages([
                'organization' => ['Cannot add municipalities to an archived organization.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $organization, $attributes): Municipality {
            $municipality = Municipality::query()->create([
                'gov_organization_id' => $organization->id,
                'name' => trim((string) $attributes['name']),
                'slug' => $this->uniqueMunicipalitySlug(
                    $organization,
                    (string) ($attributes['slug'] ?? $attributes['name']),
                ),
                'city_name' => $attributes['city_name'] ?? null,
                'state_name' => $attributes['state_name'] ?? null,
                'country_code' => $attributes['country_code'] ?? 'IN',
                'status' => GovOrganizationStatus::Active,
            ]);

            $this->audit->record(
                'municipality.created',
                Municipality::class,
                (string) $municipality->id,
                after: $this->municipalitySnapshot($municipality),
                context: [
                    'organization_slug' => $organization->slug,
                    'slug' => $municipality->slug,
                ],
                actor: $actor,
            );

            return $municipality->load('organization');
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateMunicipality(
        User $actor,
        Municipality $municipality,
        array $attributes,
    ): Municipality {
        return DB::transaction(function () use ($actor, $municipality, $attributes): Municipality {
            $before = $this->municipalitySnapshot($municipality);

            $municipality->fill([
                'name' => trim((string) $attributes['name']),
                'city_name' => $attributes['city_name'] ?? $municipality->city_name,
                'state_name' => $attributes['state_name'] ?? $municipality->state_name,
                'country_code' => $attributes['country_code'] ?? $municipality->country_code,
            ]);

            if (isset($attributes['slug']) && $attributes['slug'] !== $municipality->slug) {
                $municipality->slug = $this->uniqueMunicipalitySlug(
                    $municipality->organization,
                    (string) $attributes['slug'],
                    $municipality->id,
                );
            }

            $municipality->save();

            $this->audit->record(
                'municipality.updated',
                Municipality::class,
                (string) $municipality->id,
                before: $before,
                after: $this->municipalitySnapshot($municipality->fresh()),
                actor: $actor,
            );

            return $municipality->fresh(['organization']);
        });
    }

    private function uniqueOrgSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while ($this->orgSlugExists($slug, $ignoreId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function orgSlugExists(string $slug, ?int $ignoreId = null): bool
    {
        return GovOrganization::query()
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
    }

    private function uniqueMunicipalitySlug(
        GovOrganization $organization,
        string $value,
        ?int $ignoreId = null,
    ): string {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while ($this->municipalitySlugExists($organization->id, $slug, $ignoreId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function municipalitySlugExists(
        int $organizationId,
        string $slug,
        ?int $ignoreId = null,
    ): bool {
        return Municipality::query()
            ->where('gov_organization_id', $organizationId)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function orgSnapshot(GovOrganization $organization): array
    {
        return $organization->only([
            'name',
            'slug',
            'org_type',
            'status',
            'contact_email',
            'contact_phone',
            'website',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function municipalitySnapshot(Municipality $municipality): array
    {
        return $municipality->only([
            'name',
            'slug',
            'city_name',
            'state_name',
            'country_code',
            'status',
        ]);
    }
}
