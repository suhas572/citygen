<?php

namespace App\Http\Requests\Moderation;

use App\Enums\ContentFlagReason;
use App\Enums\ContentFlagTargetType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContentFlagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'target_type' => ['required', Rule::enum(ContentFlagTargetType::class)],
            'target_uuid' => ['required', 'uuid'],
            'reason' => ['required', Rule::enum(ContentFlagReason::class)],
            'details' => ['nullable', 'string', 'max:500'],
        ];
    }
}
