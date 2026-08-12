<?php

namespace App\Http\Requests\Moderation;

use App\Enums\ModerationDecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerateContentRequest extends FormRequest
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
            'decision' => ['required', Rule::enum(ModerationDecision::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
