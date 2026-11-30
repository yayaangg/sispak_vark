<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $diagnoses = $request->user()
            ->diagnoses()
            ->with(['results.category'])
            ->latest('tanggal_diagnosa')
            ->latest('id')
            ->paginate(10);

        return view('student.history.index', [
            'diagnoses' => $diagnoses,
        ]);
    }
}
