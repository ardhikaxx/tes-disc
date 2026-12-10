<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class SaveDiscAnswerRequest extends FormRequest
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
            'group_id' => ['required', 'integer', 'exists:disc_question_groups,id'],
            'most_item_id' => ['required', 'integer', 'exists:disc_items,id'],
            'least_item_id' => ['required', 'integer', 'exists:disc_items,id', 'different:most_item_id'],
            'current_group_number' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'most_item_id.required' => 'Silakan pilih satu pernyataan yang PALING sesuai (MOST).',
            'least_item_id.required' => 'Silakan pilih satu pernyataan yang PALING TIDAK sesuai (LEAST).',
            'least_item_id.different' => 'Pilihan MOST dan LEAST tidak boleh menggunakan pernyataan yang sama.',
        ];
    }
}
