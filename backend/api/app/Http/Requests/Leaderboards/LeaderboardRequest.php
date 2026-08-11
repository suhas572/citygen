<?php

namespace App\Http\Requests\Leaderboards;

use App\Enums\LeaderboardPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaderboardRequest extends FormRequest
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
            'period' => ['sometimes', 'string', Rule::enum(LeaderboardPeriod::class)],
        ];
    }
}
