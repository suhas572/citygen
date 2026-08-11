<?php

namespace App\Http\Resources;

use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin NotificationPreference */
class NotificationPreferenceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'nearby_hazards' => $this->nearby_hazards,
            'report_updates' => $this->report_updates,
            'verification_requests' => $this->verification_requests,
            'comments' => $this->comments,
            'resolution' => $this->resolution,
            'navigation_hazards' => $this->navigation_hazards,
            'badges' => $this->badges,
            'challenges' => $this->challenges,
            'government_updates' => $this->government_updates,
            'system_announcements' => $this->system_announcements,
            'push_enabled' => $this->push_enabled,
        ];
    }
}
