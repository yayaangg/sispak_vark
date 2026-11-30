<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use App\Services\DiagnosisService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosisController extends Controller
{
    public function __construct(
        private readonly DiagnosisService $diagnosisService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $diagnoses = Diagnosis::query()
            ->with(['user', 'results.category'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('user', function ($userQuery) use ($search): void {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($dateFrom !== '', function ($query) use ($dateFrom): void {
                $query->whereDate('tanggal_diagnosa', '>=', $dateFrom);
            })
            ->when($dateTo !== '', function ($query) use ($dateTo): void {
                $query->whereDate('tanggal_diagnosa', '<=', $dateTo);
            })
            ->latest('tanggal_diagnosa')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.diagnoses.index', [
            'diagnoses' => $diagnoses,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function show(Diagnosis $diagnosis): View
    {
        $diagnosis->load([
            'user',
            'answers.question',
            'answers.pilihanJawaban.category',
            'results.category',
        ]);

        $orderedAnswers = $diagnosis->answers->sortBy(
            fn ($answer): int => $answer->question?->urutan ?? 0
        )->values();

        $orderedResults = $diagnosis->results->sortByDesc('nilai_cf')->values();
        $calculationTrace = $this->diagnosisService->buildCalculationTrace($diagnosis);

        return view('admin.diagnoses.show', [
            'diagnosis' => $diagnosis,
            'orderedAnswers' => $orderedAnswers,
            'orderedResults' => $orderedResults,
            'calculationTrace' => $calculationTrace,
        ]);
    }
}
