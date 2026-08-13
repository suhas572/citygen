<?php

namespace App\Services\Categories;

use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CategoryService
{
    private const CACHE_KEY = 'citygen.report_categories.client';

    public function __construct(
        private readonly AuditLogService $auditLogs,
    ) {}

    /**
     * @return Collection<int, ReportCategory>
     */
    public function listForClient(): Collection
    {
        $minutes = (int) config('citygen.performance.categories_cache_minutes', 5);

        return Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes($minutes),
            fn () => ReportCategory::query()->availableForClient()->get(),
        );
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(User $actor, array $attributes): ReportCategory
    {
        $category = DB::transaction(function () use ($actor, $attributes): ReportCategory {
            $category = ReportCategory::query()->create($attributes);

            $this->auditLogs->record(
                action: 'category.created',
                entityType: ReportCategory::class,
                entityId: (string) $category->id,
                after: $this->snapshot($category),
                context: ['slug' => $category->slug],
                actor: $actor,
            );

            return $category;
        });

        $this->forgetCache();

        return $category;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(User $actor, ReportCategory $category, array $attributes): ReportCategory
    {
        $updated = DB::transaction(function () use ($actor, $category, $attributes): ReportCategory {
            $before = $this->snapshot($category);
            $category->fill($attributes);
            $category->save();

            $this->auditLogs->record(
                action: 'category.updated',
                entityType: ReportCategory::class,
                entityId: (string) $category->id,
                before: $before,
                after: $this->snapshot($category->fresh()),
                context: ['slug' => $category->slug],
                actor: $actor,
            );

            return $category->fresh();
        });

        $this->forgetCache();

        return $updated;
    }

    public function archive(User $actor, ReportCategory $category): ReportCategory
    {
        if ($category->isArchived()) {
            throw ValidationException::withMessages([
                'archived_at' => ['Category is already archived.'],
            ]);
        }

        $archived = DB::transaction(function () use ($actor, $category): ReportCategory {
            $before = $this->snapshot($category);
            $category->update([
                'archived_at' => now(),
                'is_enabled' => false,
            ]);

            $this->auditLogs->record(
                action: 'category.archived',
                entityType: ReportCategory::class,
                entityId: (string) $category->id,
                before: $before,
                after: $this->snapshot($category->fresh()),
                context: ['slug' => $category->slug],
                actor: $actor,
            );

            return $category->fresh();
        });

        $this->forgetCache();

        return $archived;
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshot(ReportCategory $category): array
    {
        return [
            'slug' => $category->slug,
            'name' => $category->name,
            'icon_key' => $category->icon_key,
            'sort_order' => $category->sort_order,
            'is_enabled' => $category->is_enabled,
            'requires_media' => $category->requires_media,
            'default_severity' => $category->default_severity?->value,
            'allowed_severities' => $category->allowed_severities,
            'archived_at' => $category->archived_at?->toIso8601String(),
        ];
    }
}
