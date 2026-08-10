<?php

namespace App\Http\Resources;

use App\Models\ReportVerification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportVerification */
class ReportVerificationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'response' => $this->response?->value,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
