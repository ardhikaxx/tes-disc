<?php

namespace App\Http\Requests\Public;

use App\Models\DiscTest;
use Illuminate\Foundation\Http\FormRequest;

class StartDiscAttemptRequest extends FormRequest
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
        $test = DiscTest::query()->find($this->input('disc_test_id'));
        $requireEmail = $test?->require_email ?? false;

        return [
            'disc_test_id' => ['required', 'integer', 'exists:disc_tests,id'],
            'participant_name' => ['required', 'string', 'min:2', 'max:150'],
            'participant_email' => [$requireEmail ? 'required' : 'nullable', 'email', 'max:180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'participant_name.required' => 'Nama lengkap wajib diisi sebelum memulai tes.',
            'participant_name.min' => 'Nama lengkap minimal terdiri dari 2 karakter.',
            'participant_email.required' => 'Alamat email wajib diisi untuk instrumen tes ini.',
            'participant_email.email' => 'Format alamat email tidak valid.',
        ];
    }
}
