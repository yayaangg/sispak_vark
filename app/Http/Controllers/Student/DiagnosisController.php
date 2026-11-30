<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitDiagnosisRequest;
use App\Models\Diagnosis;
use App\Models\Question;
use App\Services\DiagnosisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class DiagnosisController extends Controller
{
    public function __construct(
        private readonly DiagnosisService $diagnosisService
    ) {}

    public function create(): View
    {
        $questions = Question::query()
            ->active()
            ->with(['pilihanJawaban' => fn ($query) => $query->active()->with('category')->orderBy('id')])
            ->orderBy('urutan')
            ->get();

        $isReady = $questions->isNotEmpty()
            && $questions->every(fn (Question $question): bool => $question->pilihanJawaban->count() === 4);

        return view('student.diagnosis.create', [
            'questions' => $questions,
            'isReady' => $isReady,
        ]);
    }

    public function store(SubmitDiagnosisRequest $request): RedirectResponse
    {
        try {
            $diagnosis = $this->diagnosisService->submitDiagnosis(
                $request->user(),
                $request->validated('answers')
            );
        } catch (Throwable $exception) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses diagnosis: '.$exception->getMessage());
        }

        return redirect()->route('student.diagnosis.show', $diagnosis)
            ->with('success', 'Diagnosis gaya belajar VARK berhasil diselesaikan.');
    }

    public function show(Request $request, Diagnosis $diagnosis): View
    {
        Gate::authorize('view', $diagnosis);

        $diagnosis->load([
            'user',
            'results.category',
            'answers.question',
            'answers.pilihanJawaban.category',
        ]);

        $orderedResults = $diagnosis->results->sortByDesc('nilai_cf')->values();
        $highestResults = $diagnosis->highestResults();
        $allNonPositive = $diagnosis->hasAllNonPositiveResults();

        return view('student.diagnosis.show', [
            'diagnosis' => $diagnosis,
            'orderedResults' => $orderedResults,
            'highestResults' => $highestResults,
            'allNonPositive' => $allNonPositive,
        ]);
    }
}
