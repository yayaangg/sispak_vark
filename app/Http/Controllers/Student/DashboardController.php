<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $categories = Category::query()->orderBy('id')->get();
        $activeQuestionCount = Question::query()->active()->count();

        $latestDiagnosis = $user->diagnoses()
            ->with(['results.category'])
            ->latest('tanggal_diagnosa')
            ->latest('id')
            ->first();

        return view('student.dashboard', [
            'user' => $user,
            'categories' => $categories,
            'activeQuestionCount' => $activeQuestionCount,
            'latestDiagnosis' => $latestDiagnosis,
        ]);
    }
}
