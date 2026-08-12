<?php

namespace App\Http\Requests\Moderation;

use Illuminate\Foundation\Http\FormRequest;

class MergeDuplicateReportsRequest extends FormRequest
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
            'primary_report_uuid' => ['required', 'uuid'],
            'duplicate_report_uuid' => ['required', 'uuid', 'different:primary_report_uuid'],
        ];
    }
}
