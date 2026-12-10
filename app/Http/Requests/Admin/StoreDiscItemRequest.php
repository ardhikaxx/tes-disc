<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscItemRequest extends FormRequest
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
            'disc_question_group_id' => ['required', 'integer', 'exists:disc_question_groups,id'],
            'disc_dimension_id' => ['nullable', 'integer', 'exists:disc_dimensions,id'],
            'least_dimension_id' => ['nullable', 'integer', 'exists:disc_dimensions,id'],
            'item_code' => ['nullable', 'string', 'max:30'],
            'statement_text' => ['required', 'string', 'min:3', 'max:500'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
