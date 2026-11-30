<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreQuestionRequest extends FormRequest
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
            'kode_pertanyaan' => ['required', 'string', 'max:10', 'unique:questions,kode_pertanyaan'],
            'pertanyaan' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_pertanyaan.required' => 'Kode pertanyaan wajib diisi.',
            'kode_pertanyaan.unique' => 'Kode pertanyaan sudah digunakan.',
            'pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            'urutan.required' => 'Urutan pertanyaan wajib diisi.',
            'urutan.min' => 'Urutan minimal bernilai 1.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->boolean('is_active')) {
                $validator->errors()->add(
                    'is_active',
                    'Pertanyaan baru harus dibuat dalam status nonaktif terlebih dahulu sampai memiliki tepat 4 pilihan jawaban aktif.'
                );
            }
        });
    }
}
