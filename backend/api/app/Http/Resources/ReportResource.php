<?php

namespace App\Http\Resources;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Report */
class ReportResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'category' => [
                'id' => $this->category?->slug,
                'slug' => $this->category?->slug,
                'name' => $this->category?->name,
                'icon_key' => $this->category?->icon_key,
            ],
            'severity' => $this->severity?->value,
            'status' => $this->status?->value,
            'citizen_status_label' => $this->citizenStatusLabel(),
            'confirmations' => $this->when(
                isset($this->confirmations_count),
                (int) $this->confirmations_count,
            ),
            'description' => $this->description,
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'accuracy' => $this->location_accuracy,
            ],
            'reporter' => $this->when($this->relationLoaded('reporter'), function (): array {
                $profile = $this->reporter?->profile;

                return [
                    'display_name' => $profile?->display_name
                        ?? $this->reporter?->name
                        ?? 'Citizen',
                ];
            }),
            'verification_due_at' => $this->verification_due_at?->toIso8601String(),
            'expires_at' => $this->expires_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'media' => ReportMediaResource::collection($this->whenLoaded('media')),
            'comments' => ReportCommentResource::collection($this->whenLoaded('comments')),
            'assignment' => new ReportAssignmentResource($this->whenLoaded('assignment')),
            'official_updates' => OfficialUpdateResource::collection($this->whenLoaded('officialUpdates')),
        ];
    }

    private function citizenStatusLabel(): string
    {
        return match ($this->status) {
            ReportStatus::Reported => 'Reported',
            ReportStatus::NeedsVerification => 'Needs verification',
            ReportStatus::CommunityVerified => 'Community verified',
            ReportStatus::SentToDepartment => 'Sent to department',
            ReportStatus::InProgress => 'In progress',
            ReportStatus::Resolved => 'Resolved',
            ReportStatus::Expired => 'Expired',
            default => 'Reported',
        };
    }
}
