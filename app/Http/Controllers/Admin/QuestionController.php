<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(): View
    {
        $questions = Question::query()
            ->withCount([
                'pilihanJawaban',
                'pilihanJawaban as active_options_count' => fn ($query) => $query->where('is_active', true),
                'diagnosisAnswers',
            ])
            ->orderBy('urutan')
            ->paginate(20);

        return view('admin.questions.index', [
            'questions' => $questions,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) Question::query()->max('urutan')) + 1;

        return view('admin.questions.create', [
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(StoreQuestionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Question::query()->create([
            'kode_pertanyaan' => $validated['kode_pertanyaan'],
            'pertanyaan' => $validated['pertanyaan'],
            'urutan' => $validated['urutan'],
            'is_active' => false,
        ]);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil ditambahkan dalam status nonaktif. Tambahkan 4 pilihan jawaban aktif sebelum mengaktifkannya.');
    }

    public function edit(Question $question): View
    {
        $question->load(['pilihanJawaban.category']);

        return view('admin.questions.edit', [
            'question' => $question,
        ]);
    }

    public function update(UpdateQuestionRequest $request, Question $question): RedirectResponse
    {
        $validated = $request->validated();

        $question->update([
            'kode_pertanyaan' => $validated['kode_pertanyaan'],
            'pertanyaan' => $validated['pertanyaan'],
            'urutan' => $validated['urutan'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function toggleActive(Question $question): RedirectResponse
    {
        if (! $question->is_active) {
            $activeCount = $question->pilihanJawaban()->active()->count();

            if ($activeCount !== 4) {
                return back()->with('error', "Pertanyaan {$question->kode_pertanyaan} harus memiliki tepat 4 pilihan jawaban aktif sebelum diaktifkan.");
            }
        }

        $question->update([
            'is_active' => ! $question->is_active,
        ]);

        $statusLabel = $question->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Pertanyaan {$question->kode_pertanyaan} berhasil {$statusLabel}.");
    }

    public function destroy(Question $question): RedirectResponse
    {
        if ($question->isUsedInHistory() || $question->pilihanJawaban()->exists()) {
            return back()->with('error', 'Pertanyaan tidak dapat dihapus karena masih memiliki pilihan jawaban atau riwayat diagnosis. Nonaktifkan pertanyaan bila tidak ingin digunakan.');
        }

        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
