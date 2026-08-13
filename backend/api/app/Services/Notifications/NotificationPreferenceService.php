<?php

namespace App\Services\Notifications;

use App\Enums\NotificationType;
use App\Models\NotificationPreference;
use App\Models\User;

final class NotificationPreferenceService
{
    public function forUser(User $user): NotificationPreference
    {
        return NotificationPreference::query()->firstOrCreate(
            ['user_id' => $user->id],
            $this->defaults(),
        );
    }

    /**
     * @param  array<string, bool>  $changes
     */
    public function update(User $user, array $changes): NotificationPreference
    {
        $preferences = $this->forUser($user);
        $allowed = array_keys($this->defaults());

        $payload = [];

        foreach ($allowed as $key) {
            if (array_key_exists($key, $changes)) {
                $payload[$key] = (bool) $changes[$key];
            }
        }

        if ($payload !== []) {
            $preferences->update($payload);
        }

        return $preferences->fresh();
    }

    /**
     * @return array<string, bool>
     */
    public function defaults(): array
    {
        return [
            'nearby_hazards' => true,
            'report_updates' => true,
            'verification_requests' => true,
            'comments' => true,
            'resolution' => true,
            'navigation_hazards' => true,
            'badges' => true,
            'challenges' => true,
            'government_updates' => true,
            'system_announcements' => true,
            'push_enabled' => true,
        ];
    }

    public function allows(User $user, NotificationType $type): bool
    {
        $preferences = $this->forUser($user);

        return match ($type) {
            NotificationType::Comment => $preferences->comments,
            NotificationType::VerificationRequest => $preferences->verification_requests,
            NotificationType::ReportUpdate => $preferences->report_updates,
            NotificationType::Resolution => $preferences->resolution,
            NotificationType::Badge => $preferences->badges,
            NotificationType::NavigationHazard => $preferences->navigation_hazards,
            NotificationType::Challenge => $preferences->challenges,
            NotificationType::GovernmentUpdate => $preferences->government_updates,
            NotificationType::SystemAnnouncement => $preferences->system_announcements,
        };
    }
}
