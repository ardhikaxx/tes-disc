<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscInterpretationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'disc_test_version_id' => ['nullable', 'integer', 'exists:disc_test_versions,id'],
            'disc_dimension_id' => ['nullable', 'integer', 'exists:disc_dimensions,id'],
            'disc_pattern_id' => ['nullable', 'integer', 'exists:disc_patterns,id'],
            'interpretation_type' => ['required', 'in:DIMENSION,PATTERN,SCORE_BAND'],
            'score_band' => ['nullable', 'string', 'max:30'],
            'min_score' => ['nullable', 'numeric'],
            'max_score' => ['nullable', 'numeric'],
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['required', 'string'],
            'decision_making' => ['nullable', 'string'],
            'communication_style' => ['nullable', 'string'],
            'work_environment' => ['nullable', 'string'],
            'strengths_text' => ['nullable', 'string'],
            'challenges_text' => ['nullable', 'string'],
            'development_advice_text' => ['nullable', 'string'],
            'source_reference' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
