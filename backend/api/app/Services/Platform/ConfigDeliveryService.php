<?php

namespace App\Services\Platform;

use Illuminate\Support\Facades\Cache;

final class ConfigDeliveryService
{
    private const CACHE_KEY = 'citygen.public_config';

    public function __construct(
        private readonly AppSettingsService $settings,
        private readonly FeatureFlagService $flags,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function publicConfig(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(5), function (): array {
            $dbSettings = $this->settings->publicSettings();
            $versionSetting = $dbSettings['config.version'] ?? [];

            return [
                'version' => (string) (is_array($versionSetting)
                    ? ($versionSetting['value'] ?? '1')
                    : $versionSetting),
                'feature_flags' => $this->flags->enabledMap(),
                'navigation' => $this->navigationConfig($dbSettings),
                'rewards' => $this->rewardsConfig($dbSettings),
                'platform' => $this->platformConfig($dbSettings),
            ];
        });
    }

    /**
     * @param  array<string, mixed>  $dbSettings
     * @return array<string, mixed>
     */
    private function navigationConfig(array $dbSettings): array
    {
        $stored = $dbSettings['navigation.policy'] ?? [];

        return [
            'corridor_width_meters' => (int) ($stored['corridor_width_meters']
                ?? config('citygen.navigation.corridor_width_meters')),
            'max_safer_extra_minutes' => (int) ($stored['max_safer_extra_minutes']
                ?? config('citygen.navigation.max_safer_extra_minutes')),
            'hazard_lookahead_meters' => (int) ($stored['hazard_lookahead_meters']
                ?? config('citygen.navigation.hazard_lookahead_meters')),
            'hazard_warning_cooldown_seconds' => (int) ($stored['hazard_warning_cooldown_seconds']
                ?? config('citygen.navigation.hazard_warning_cooldown_seconds')),
        ];
    }

    /**
     * @param  array<string, mixed>  $dbSettings
     * @return array<string, mixed>
     */
    private function rewardsConfig(array $dbSettings): array
    {
        $stored = $dbSettings['rewards.display'] ?? [];

        return [
            'xp_report_created' => (int) ($stored['xp_report_created']
                ?? config('citygen.xp.report_created')),
            'xp_verification_submitted' => (int) ($stored['xp_verification_submitted']
                ?? config('citygen.xp.verification_submitted')),
            'xp_comment_created' => (int) ($stored['xp_comment_created']
                ?? config('citygen.xp.comment_created')),
        ];
    }

    /**
     * @param  array<string, mixed>  $dbSettings
     * @return array<string, mixed>
     */
    private function platformConfig(array $dbSettings): array
    {
        $stored = $dbSettings['platform.limits'] ?? [];

        return [
            'comment_max_length' => (int) ($stored['comment_max_length']
                ?? config('citygen.comments.max_length')),
            'media_max_size_kb' => (int) ($stored['media_max_size_kb']
                ?? config('citygen.media.max_size_kb')),
        ];
    }
}
