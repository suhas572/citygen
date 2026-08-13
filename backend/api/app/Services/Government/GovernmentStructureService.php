<?php

namespace App\Services\Government;

use App\Enums\GovOfficerRole;
use App\Enums\GovOrganizationStatus;
use App\Enums\JurisdictionType;
use App\Models\CategoryDepartmentMap;
use App\Models\Department;
use App\Models\GovOfficer;
use App\Models\GovOrganization;
use App\Models\Jurisdiction;
use App\Models\Municipality;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class GovernmentStructureService
{
    public function __construct(
        private readonly AuditLogService $audit,
    ) {}

    /**
     * @return Collection<int, Department>
     */
    public function listDepartments(?GovOrganization $organization = null): Collection
    {
        return Department::query()
            ->with(['organization', 'municipality', 'jurisdictions'])
            ->when($organization !== null, fn ($query) => $query->where('gov_organization_id', $organization->id))
            ->where('status', GovOrganizationStatus::Active)
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createDepartment(User $actor, array $attributes): Department
    {
        $organization = GovOrganization::query()->findOrFail($attributes['gov_organization_id']);
        $municipality = isset($attributes['municipality_id'])
            ? Municipality::query()->findOrFail($attributes['municipality_id'])
            : null;

        if ($municipality !== null && $municipality->gov_organization_id !== $organization->id) {
            throw ValidationException::withMessages([
                'municipality_id' => ['Municipality does not belong to this organization.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $attributes, $organization, $municipality): Department {
            $department = Department::query()->create([
                'gov_organization_id' => $organization->id,
                'municipality_id' => $municipality?->id,
                'name' => trim((string) $attributes['name']),
                'slug' => $this->uniqueDepartmentSlug($organization->id, (string) ($attributes['slug'] ?? $attributes['name'])),
                'description' => $attributes['description'] ?? null,
                'contact_email' => $attributes['contact_email'] ?? null,
                'status' => GovOrganizationStatus::Active,
            ]);

            $this->audit->record(
                'department.created',
                Department::class,
                (string) $department->id,
                after: ['name' => $department->name, 'slug' => $department->slug],
                actor: $actor,
            );

            return $department->load(['organization', 'municipality']);
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createJurisdiction(User $actor, Municipality $municipality, array $attributes): Jurisdiction
    {
        return DB::transaction(function () use ($actor, $municipality, $attributes): Jurisdiction {
            $jurisdiction = Jurisdiction::query()->create([
                'municipality_id' => $municipality->id,
                'name' => trim((string) $attributes['name']),
                'slug' => $this->uniqueJurisdictionSlug($municipality->id, (string) ($attributes['slug'] ?? $attributes['name'])),
                'jurisdiction_type' => $attributes['jurisdiction_type'] ?? JurisdictionType::Ward->value,
                'center_latitude' => $attributes['center_latitude'] ?? null,
                'center_longitude' => $attributes['center_longitude'] ?? null,
                'radius_meters' => $attributes['radius_meters'] ?? null,
                'status' => GovOrganizationStatus::Active,
            ]);

            $this->audit->record(
                'jurisdiction.created',
                Jurisdiction::class,
                (string) $jurisdiction->id,
                after: ['name' => $jurisdiction->name, 'slug' => $jurisdiction->slug],
                actor: $actor,
            );

            return $jurisdiction->load('municipality');
        });
    }

    public function linkDepartmentJurisdiction(
        User $actor,
        Department $department,
        Jurisdiction $jurisdiction,
    ): void {
        if ($department->municipality_id !== null
            && $jurisdiction->municipality_id !== $department->municipality_id) {
            throw ValidationException::withMessages([
                'jurisdiction' => ['Jurisdiction must belong to the department municipality.'],
            ]);
        }

        $department->jurisdictions()->syncWithoutDetaching([$jurisdiction->id]);

        $this->audit->record(
            'department.jurisdiction.linked',
            Department::class,
            (string) $department->id,
            after: ['jurisdiction_id' => $jurisdiction->id],
            actor: $actor,
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function assignOfficer(User $actor, array $attributes): GovOfficer
    {
        $department = Department::query()->findOrFail($attributes['department_id']);
        $user = User::query()->where('uuid', $attributes['user_uuid'])->firstOrFail();

        if (GovOfficer::query()->where('user_id', $user->id)->where('department_id', $department->id)->exists()) {
            throw ValidationException::withMessages([
                'user_uuid' => ['User is already assigned to this department.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $department, $user, $attributes): GovOfficer {
            $officer = GovOfficer::query()->create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'role' => $attributes['role'] ?? GovOfficerRole::Officer->value,
                'status' => GovOrganizationStatus::Active,
                'assigned_at' => now(),
            ]);

            $this->audit->record(
                'gov_officer.assigned',
                GovOfficer::class,
                (string) $officer->id,
                after: [
                    'user_id' => $user->id,
                    'department_id' => $department->id,
                    'role' => $officer->role?->value,
                ],
                actor: $actor,
            );

            return $officer->load(['user', 'department']);
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function mapCategoryToDepartment(User $actor, array $attributes): CategoryDepartmentMap
    {
        $category = ReportCategory::query()->where('uuid', $attributes['category_uuid'])->firstOrFail();
        $department = Department::query()->findOrFail($attributes['department_id']);
        $municipality = isset($attributes['municipality_id'])
            ? Municipality::query()->findOrFail($attributes['municipality_id'])
            : null;

        $exists = CategoryDepartmentMap::query()
            ->where('report_category_id', $category->id)
            ->where('department_id', $department->id)
            ->when(
                $municipality !== null,
                fn ($query) => $query->where('municipality_id', $municipality->id),
                fn ($query) => $query->whereNull('municipality_id'),
            )
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'department_id' => ['This category is already mapped to the department.'],
            ]);
        }

        return DB::transaction(function () use ($actor, $category, $department, $municipality, $attributes): CategoryDepartmentMap {
            if (($attributes['is_primary'] ?? false) === true) {
                CategoryDepartmentMap::query()
                    ->where('report_category_id', $category->id)
                    ->when(
                        $municipality !== null,
                        fn ($query) => $query->where('municipality_id', $municipality->id),
                        fn ($query) => $query->whereNull('municipality_id'),
                    )
                    ->update(['is_primary' => false]);
            }

            $map = CategoryDepartmentMap::query()->create([
                'report_category_id' => $category->id,
                'department_id' => $department->id,
                'municipality_id' => $municipality?->id,
                'is_primary' => (bool) ($attributes['is_primary'] ?? true),
            ]);

            $this->audit->record(
                'category_department_map.created',
                CategoryDepartmentMap::class,
                (string) $map->id,
                after: [
                    'category_id' => $category->id,
                    'department_id' => $department->id,
                ],
                actor: $actor,
            );

            return $map->load(['category', 'department', 'municipality']);
        });
    }

    public function resolveDepartmentForCategory(
        ReportCategory $category,
        ?Municipality $municipality = null,
    ): ?Department {
        $map = CategoryDepartmentMap::query()
            ->with('department')
            ->where('report_category_id', $category->id)
            ->when(
                $municipality !== null,
                fn ($query) => $query->where('municipality_id', $municipality->id),
                fn ($query) => $query->whereNull('municipality_id'),
            )
            ->orderByDesc('is_primary')
            ->first();

        if ($map === null && $municipality !== null) {
            $map = CategoryDepartmentMap::query()
                ->with('department')
                ->where('report_category_id', $category->id)
                ->whereNull('municipality_id')
                ->orderByDesc('is_primary')
                ->first();
        }

        $department = $map?->department;

        return $department?->isActive() ? $department : null;
    }

    private function uniqueDepartmentSlug(int $organizationId, string $value): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (Department::query()->where('gov_organization_id', $organizationId)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function uniqueJurisdictionSlug(int $municipalityId, string $value): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (Jurisdiction::query()->where('municipality_id', $municipalityId)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
