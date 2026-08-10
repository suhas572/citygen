<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NearbyReportsRequest extends FormRequest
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
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['sometimes', 'integer', 'min:100', 'max:'.config('citygen.discovery.max_radius_meters')],
            'north' => ['sometimes', 'numeric', 'between:-90,90'],
            'south' => ['sometimes', 'numeric', 'between:-90,90'],
            'east' => ['sometimes', 'numeric', 'between:-180,180'],
            'west' => ['sometimes', 'numeric', 'between:-180,180'],
            'category_slugs' => ['sometimes', 'array', 'max:20'],
            'category_slugs.*' => ['string', 'max:255'],
            'severities' => ['sometimes', 'array', 'max:4'],
            'severities.*' => ['string', Rule::in(['low', 'medium', 'high', 'critical'])],
        ];
    }
}
