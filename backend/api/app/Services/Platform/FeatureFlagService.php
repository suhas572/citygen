<?php

namespace App\Services\Platform;

use App\Models\FeatureFlag;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

final class FeatureFlagService
{
    private const CACHE_KEY = 'citygen.feature_flags';

    public function isEnabled(string $key, ?string $scopeValue = null): bool
    {
        $flags = $this->enabledMap();

        if (! array_key_exists($key, $flags)) {
            return false;
        }

        return (bool) $flags[$key];
    }

    /**
     * @return array<string, bool>
     */
    public function enabledMap(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(5), function (): array {
            return FeatureFlag::query()
                ->where('scope', 'global')
                ->get()
                ->mapWithKeys(fn (FeatureFlag $flag): array => [
                    $flag->key => $flag->enabled,
                ])
                ->all();
        });
    }

    /**
     * @return Collection<int, FeatureFlag>
     */
    public function all(): Collection
    {
        return FeatureFlag::query()->orderBy('key')->get();
    }

    public function setEnabled(FeatureFlag $flag, bool $enabled): FeatureFlag
    {
        $flag->update(['enabled' => $enabled]);
        $this->forgetCache();

        return $flag->fresh();
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('citygen.public_config');
    }
}
