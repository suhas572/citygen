<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin User */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->relationLoaded('profile')
            ? $this->profile
            : null;

        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status->value,
            'profile' => [
                'display_name' => $profile?->display_name ?? $this->name,
                'avatar_url' => $profile?->avatar_url,
                'bio' => $profile?->bio,
                'home_city' => $profile?->home_city,
            ],
        ];
    }
}
