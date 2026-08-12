<?php

namespace App\Services\Platform;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;

final class AppSettingsService
{
    private const CACHE_KEY = 'citygen.app_settings';

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        return $settings[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(5), function (): array {
            return AppSetting::query()
                ->get()
                ->mapWithKeys(fn (AppSetting $setting): array => [
                    $setting->key => $setting->value,
                ])
                ->all();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function publicSettings(): array
    {
        return AppSetting::query()
            ->where('is_public', true)
            ->get()
            ->mapWithKeys(fn (AppSetting $setting): array => [
                $setting->key => $setting->value,
            ])
            ->all();
    }

    public function upsert(
        string $key,
        array $value,
        string $group = 'general',
        bool $isPublic = false,
    ): AppSetting {
        $setting = AppSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $value,
                'value_type' => 'json',
                'is_public' => $isPublic,
            ],
        );

        $this->forgetCache();

        return $setting;
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('citygen.feature_flags');
        Cache::forget('citygen.public_config');
    }
}
