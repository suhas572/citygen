<?php

namespace App\Http\Requests\Notifications;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $boolean = ['sometimes', 'boolean'];

        return [
            'nearby_hazards' => $boolean,
            'report_updates' => $boolean,
            'verification_requests' => $boolean,
            'comments' => $boolean,
            'resolution' => $boolean,
            'navigation_hazards' => $boolean,
            'badges' => $boolean,
            'challenges' => $boolean,
            'government_updates' => $boolean,
            'system_announcements' => $boolean,
            'push_enabled' => $boolean,
        ];
    }
}
