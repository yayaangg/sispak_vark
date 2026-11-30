<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePilihanJawabanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'kode_ciri' => ['required', 'string', 'max:20', 'unique:pilihan_jawaban,kode_ciri'],
            'teks_jawaban' => ['required', 'string'],
            'cf_rule' => ['required', 'numeric', 'min:-1', 'max:1'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_ciri.unique' => 'Kode ciri sudah terdaftar.',
            'cf_rule.min' => 'Nilai CF Rule minimal -1.',
            'cf_rule.max' => 'Nilai CF Rule maksimal 1.',
        ];
    }
}
