<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;

class CreateReportCommentRequest extends FormRequest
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
        $maxLength = (int) config('citygen.comments.max_length', 1000);

        return [
            'body' => ['required', 'string', 'min:1', 'max:'.$maxLength],
        ];
    }
}
