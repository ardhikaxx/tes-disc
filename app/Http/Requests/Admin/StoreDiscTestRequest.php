<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscTestRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', 'unique:disc_tests,slug'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions_summary' => ['nullable', 'string'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'is_active' => ['nullable', 'boolean'],
            'is_public_default' => ['nullable', 'boolean'],
            'require_email' => ['nullable', 'boolean'],
            'version_number' => ['required', 'string', 'max:30'],
            'expected_group_count' => ['required', 'integer', 'min:1', 'max:100'],
            'items_per_group' => ['required', 'integer', 'min:2', 'max:8'],
            'instrument_source' => ['nullable', 'string', 'max:255'],
        ];
    }
}
