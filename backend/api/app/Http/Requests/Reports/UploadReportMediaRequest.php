<?php

namespace App\Http\Requests\Reports;

use App\Enums\ReportMediaType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadReportMediaRequest extends FormRequest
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
        $maxKb = (int) config('citygen.media.max_size_kb', 10240);

        return [
            'file' => ['required', 'file', 'max:'.$maxKb],
            'media_type' => ['sometimes', 'string', Rule::in(array_column(ReportMediaType::cases(), 'value'))],
        ];
    }
}
