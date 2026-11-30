<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Diagnosis;
use App\Models\DiagnosisAnswer;
use App\Models\DiagnosisResult;
use App\Models\PilihanJawaban;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DiagnosisService
{
    public function __construct(
        private readonly CertaintyFactorService $cfService
    ) {}

    /**
     * Simpan jawaban diagnosis siswa dan hitung hasil CF seluruh kategori VARK dalam transaksi DB.
     *
     * @param  array<int|string, int|string>  $answersByQuestionId
     */
    public function submitDiagnosis(User $student, array $answersByQuestionId): Diagnosis
    {
        return DB::transaction(function () use ($student, $answersByQuestionId): Diagnosis {
            $questions = Question::query()
                ->active()
                ->orderBy('urutan')
                ->get();

            if ($questions->isEmpty()) {
                throw new InvalidArgumentException('Pertanyaan diagnosis tidak tersedia.');
            }

            $categories = Category::query()->orderBy('id')->get();
            $cfUser = (float) config('vark.cf_user_default', 1.0);

            $diagnosis = Diagnosis::query()->create([
                'user_id' => $student->id,
                'tanggal_diagnosa' => now(),
                'status' => 'diproses',
            ]);

            $evidencesByCategory = [];
            foreach ($categories as $category) {
                $evidencesByCategory[$category->id] = [];
            }

            foreach ($questions as $question) {
                $selectedOptionId = $answersByQuestionId[$question->id] ?? $answersByQuestionId[(string) $question->id] ?? null;

                if ($selectedOptionId === null) {
                    throw new InvalidArgumentException("Jawaban untuk pertanyaan {$question->kode_pertanyaan} belum dipilih.");
                }

                $option = PilihanJawaban::query()
                    ->active()
                    ->where('id', (int) $selectedOptionId)
                    ->where('question_id', $question->id)
                    ->first();

                if ($option === null) {
                    throw new InvalidArgumentException("Pilihan jawaban untuk pertanyaan {$question->kode_pertanyaan} tidak valid atau nonaktif.");
                }

                $cfEvidence = $this->cfService->calculateEvidence($cfUser, (float) $option->cf_rule);

                DiagnosisAnswer::query()->create([
                    'diagnosis_id' => $diagnosis->id,
                    'question_id' => $question->id,
                    'pilihan_jawaban_id' => $option->id,
                    'cf_user' => $cfUser,
                    'cf_hasil' => $cfEvidence,
                ]);

                $evidencesByCategory[$option->category_id][] = $cfEvidence;
            }

            $categoryCfs = [];
            foreach ($categories as $category) {
                $combined = $this->cfService->combineSequential($evidencesByCategory[$category->id] ?? []);
                $categoryCfs[$category->id] = $combined['final_cf'];
            }

            $dominant = $this->cfService->determineDominantCategories($categoryCfs);

            foreach ($categories as $category) {
                $finalCf = $categoryCfs[$category->id];

                DiagnosisResult::query()->create([
                    'diagnosis_id' => $diagnosis->id,
                    'category_id' => $category->id,
                    'nilai_cf' => $finalCf,
                    'persentase' => $this->cfService->calculatePercentage($finalCf),
                    'tingkat_keyakinan' => $this->cfService->resolveConfidenceLevel($finalCf),
                    'is_highest' => in_array($category->id, $dominant['highest_ids'], true),
                ]);
            }

            $diagnosis->update(['status' => 'selesai']);

            return $diagnosis->load([
                'user',
                'answers.question',
                'answers.pilihanJawaban.category',
                'results.category',
            ]);
        });
    }

    /**
     * Susun jejak perhitungan CF per kategori untuk keperluan audit dan tampilan detail admin.
     *
     * @return array<int, array{
     *     category: Category,
     *     evidences: list<array{
     *         kode_pertanyaan: string,
     *         kode_ciri: string,
     *         cf_rule: float,
     *         cf_user: float,
     *         cf_hasil: float
     *     }>,
     *     steps: list<array{
     *         step: int,
     *         cf_lama: float,
     *         cf_baru: float,
     *         cf_combine: float,
     *         formula: string
     *     }>,
     *     final_cf: float
     * }>
     */
    public function buildCalculationTrace(Diagnosis $diagnosis): array
    {
        $diagnosis->loadMissing([
            'answers.question',
            'answers.pilihanJawaban.category',
            'results.category',
        ]);

        $categories = Category::query()->orderBy('id')->get();
        $orderedAnswers = $diagnosis->answers->sortBy(
            fn (DiagnosisAnswer $answer): int => $answer->question?->urutan ?? 0
        );

        $trace = [];

        foreach ($categories as $category) {
            $categoryAnswers = $orderedAnswers->filter(
                fn (DiagnosisAnswer $answer): bool => $answer->pilihanJawaban?->category_id === $category->id
            );

            $evidences = [];
            $cfValues = [];

            foreach ($categoryAnswers as $answer) {
                $cfValues[] = (float) $answer->cf_hasil;
                $evidences[] = [
                    'kode_pertanyaan' => $answer->question?->kode_pertanyaan ?? '-',
                    'kode_ciri' => $answer->pilihanJawaban?->kode_ciri ?? '-',
                    'cf_rule' => (float) ($answer->pilihanJawaban?->cf_rule ?? 0.0),
                    'cf_user' => (float) $answer->cf_user,
                    'cf_hasil' => (float) $answer->cf_hasil,
                ];
            }

            $combined = $this->cfService->combineSequential($cfValues);

            $trace[$category->id] = [
                'category' => $category,
                'evidences' => $evidences,
                'steps' => $combined['steps'],
                'final_cf' => $combined['final_cf'],
            ];
        }

        return $trace;
    }
}
