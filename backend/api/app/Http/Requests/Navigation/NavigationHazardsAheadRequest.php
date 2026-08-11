<?php

namespace App\Http\Requests\Navigation;

use Illuminate\Foundation\Http\FormRequest;

class NavigationHazardsAheadRequest extends FormRequest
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
            'polyline' => ['required', 'array', 'min:2'],
            'polyline.*.latitude' => ['required', 'numeric', 'between:-90,90'],
            'polyline.*.longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
