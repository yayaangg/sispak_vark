<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateQuestionRequest extends FormRequest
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
        /** @var Question $question */
        $question = $this->route('question');

        return [
            'kode_pertanyaan' => [
                'required',
                'string',
                'max:10',
                Rule::unique('questions', 'kode_pertanyaan')->ignore($question->id),
            ],
            'pertanyaan' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->boolean('is_active')) {
                return;
            }

            /** @var Question $question */
            $question = $this->route('question');
            $activeOptions = $question->pilihanJawaban()->active()->get();

            if ($activeOptions->count() !== 4) {
                $validator->errors()->add(
                    'is_active',
                    'Pertanyaan aktif harus memiliki tepat 4 pilihan jawaban aktif terlebih dahulu.'
                );
            }
        });
    }
}
