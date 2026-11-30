<?php

namespace App\Http\Requests;

use App\Models\PilihanJawaban;
use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SubmitDiagnosisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isStudent();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer', 'exists:pilihan_jawaban,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answers.required' => 'Seluruh pertanyaan diagnosis wajib dijawab.',
            'answers.array' => 'Format jawaban tidak valid.',
            'answers.*.required' => 'Setiap pertanyaan harus memiliki satu pilihan jawaban.',
            'answers.*.integer' => 'Pilihan jawaban tidak valid.',
            'answers.*.exists' => 'Pilihan jawaban tidak ditemukan.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $answers = $this->input('answers', []);
            if (! is_array($answers)) {
                return;
            }

            $activeQuestions = Question::query()
                ->active()
                ->orderBy('urutan')
                ->get(['id', 'kode_pertanyaan']);

            if ($activeQuestions->isEmpty()) {
                $validator->errors()->add('answers', 'Belum ada pertanyaan aktif yang dapat digunakan untuk diagnosis.');

                return;
            }

            $activeOptions = PilihanJawaban::query()
                ->active()
                ->whereIn('question_id', $activeQuestions->pluck('id'))
                ->get(['id', 'question_id'])
                ->keyBy('id');

            foreach ($activeQuestions as $question) {
                $selectedId = $answers[$question->id] ?? $answers[(string) $question->id] ?? null;

                if ($selectedId === null || $selectedId === '') {
                    $validator->errors()->add(
                        "answers.{$question->id}",
                        "Pertanyaan {$question->kode_pertanyaan} belum dijawab."
                    );

                    continue;
                }

                $option = $activeOptions->get((int) $selectedId);
                if ($option === null || (int) $option->question_id !== (int) $question->id) {
                    $validator->errors()->add(
                        "answers.{$question->id}",
                        "Pilihan jawaban untuk pertanyaan {$question->kode_pertanyaan} tidak valid atau nonaktif."
                    );
                }
            }
        });
    }
}
