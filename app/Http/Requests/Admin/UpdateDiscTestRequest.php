<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDiscTestRequest extends FormRequest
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
        $test = $this->route('discTest');

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('disc_tests', 'slug')->ignore($test?->id)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions_summary' => ['nullable', 'string'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'is_public_default' => ['nullable', 'boolean'],
            'require_email' => ['nullable', 'boolean'],
        ];
    }
}
