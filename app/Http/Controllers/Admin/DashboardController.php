<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Diagnosis;
use App\Models\DiagnosisResult;
use App\Models\PilihanJawaban;
use App\Models\Question;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_users' => User::query()->count(),
            'total_students' => User::query()->where('role', 'siswa')->count(),
            'total_questions' => Question::query()->count(),
            'total_options' => PilihanJawaban::query()->count(),
            'total_diagnoses' => Diagnosis::query()->count(),
        ];

        $categories = Category::query()->orderBy('id')->get();

        $distributionCounts = DiagnosisResult::query()
            ->where('is_highest', true)
            ->selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $distribution = $categories->map(fn (Category $category): array => [
            'category' => $category,
            'total' => (int) ($distributionCounts[$category->id] ?? 0),
        ]);

        $recentDiagnoses = Diagnosis::query()
            ->with(['user', 'results.category'])
            ->latest('tanggal_diagnosa')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'distribution' => $distribution,
            'recentDiagnoses' => $recentDiagnoses,
        ]);
    }
}
