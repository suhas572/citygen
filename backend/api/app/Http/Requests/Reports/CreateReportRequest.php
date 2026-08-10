<?php

namespace App\Http\Requests\Reports;

use App\Enums\ReportSeverity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateReportRequest extends FormRequest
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
        return [
            'category_slug' => ['required', 'string', 'max:255'],
            'severity' => ['required', 'string', Rule::in(ReportSeverity::values())],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_accuracy' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'media_attached' => ['sometimes', 'boolean'],
            'linked_primary_uuid' => ['nullable', 'uuid', 'exists:reports,uuid'],
        ];
    }
}
