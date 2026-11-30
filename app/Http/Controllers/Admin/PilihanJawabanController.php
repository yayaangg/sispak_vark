<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePilihanJawabanRequest;
use App\Http\Requests\UpdatePilihanJawabanRequest;
use App\Models\Category;
use App\Models\PilihanJawaban;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PilihanJawabanController extends Controller
{
    public function index(Request $request): View
    {
        $questionId = $request->query('question_id');
        $categoryId = $request->query('category_id');

        $options = PilihanJawaban::query()
            ->with(['question', 'category'])
            ->withCount('diagnosisAnswers')
            ->when($questionId !== null && $questionId !== '', function ($query) use ($questionId): void {
                $query->where('question_id', (int) $questionId);
            })
            ->when($categoryId !== null && $categoryId !== '', function ($query) use ($categoryId): void {
                $query->where('category_id', (int) $categoryId);
            })
            ->join('questions', 'questions.id', '=', 'pilihan_jawaban.question_id')
            ->orderBy('questions.urutan')
            ->orderBy('pilihan_jawaban.id')
            ->select('pilihan_jawaban.*')
            ->paginate(64)
            ->withQueryString();

        return view('admin.pilihan-jawaban.index', [
            'options' => $options,
            'questions' => Question::query()->orderBy('urutan')->get(),
            'categories' => Category::query()->orderBy('id')->get(),
            'selectedQuestionId' => $questionId,
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        return view('admin.pilihan-jawaban.create', [
            'questions' => Question::query()->orderBy('urutan')->get(),
            'categories' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function store(StorePilihanJawabanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        PilihanJawaban::query()->create([
            'question_id' => $validated['question_id'],
            'category_id' => $validated['category_id'],
            'kode_ciri' => $validated['kode_ciri'],
            'teks_jawaban' => $validated['teks_jawaban'],
            'cf_rule' => $validated['cf_rule'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pilihan-jawaban.index')
            ->with('success', 'Pilihan jawaban berhasil ditambahkan.');
    }

    public function edit(PilihanJawaban $pilihanJawaban): View
    {
        return view('admin.pilihan-jawaban.edit', [
            'option' => $pilihanJawaban,
            'questions' => Question::query()->orderBy('urutan')->get(),
            'categories' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function update(UpdatePilihanJawabanRequest $request, PilihanJawaban $pilihanJawaban): RedirectResponse
    {
        $validated = $request->validated();

        $pilihanJawaban->update([
            'question_id' => $validated['question_id'],
            'category_id' => $validated['category_id'],
            'kode_ciri' => $validated['kode_ciri'],
            'teks_jawaban' => $validated['teks_jawaban'],
            'cf_rule' => $validated['cf_rule'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.pilihan-jawaban.index')
            ->with('success', 'Pilihan jawaban berhasil diperbarui.');
    }

    public function toggleActive(PilihanJawaban $pilihanJawaban): RedirectResponse
    {
        $pilihanJawaban->update([
            'is_active' => ! $pilihanJawaban->is_active,
        ]);

        $statusLabel = $pilihanJawaban->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Pilihan jawaban {$pilihanJawaban->kode_ciri} berhasil {$statusLabel}.");
    }

    public function destroy(PilihanJawaban $pilihanJawaban): RedirectResponse
    {
        if ($pilihanJawaban->isUsedInHistory()) {
            return back()->with('error', 'Pilihan jawaban tidak dapat dihapus karena sudah pernah digunakan dalam riwayat diagnosis. Silakan nonaktifkan pilihan ini.');
        }

        $pilihanJawaban->delete();

        return redirect()->route('admin.pilihan-jawaban.index')
            ->with('success', 'Pilihan jawaban berhasil dihapus.');
    }
}
