<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiagnosisController as AdminDiagnosisController;
use App\Http\Controllers\Admin\PilihanJawabanController as AdminPilihanJawabanController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\DiagnosisController as StudentDiagnosisController;
use App\Http\Controllers\Student\HistoryController as StudentHistoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing', [
        'categories' => Category::query()->orderBy('id')->get(),
    ]);
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:siswa')->prefix('siswa')->name('student.')->group(function (): void {
        Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
        Route::get('/diagnosis', [StudentDiagnosisController::class, 'create'])->name('diagnosis.create');
        Route::post('/diagnosis', [StudentDiagnosisController::class, 'store'])->name('diagnosis.store');
        Route::get('/diagnosis/{diagnosis}', [StudentDiagnosisController::class, 'show'])->name('diagnosis.show');
        Route::get('/riwayat', [StudentHistoryController::class, 'index'])->name('history.index');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);

        Route::patch('questions/{question}/toggle', [AdminQuestionController::class, 'toggleActive'])
            ->name('questions.toggle');
        Route::resource('questions', AdminQuestionController::class)->except(['show']);

        Route::patch('pilihan-jawaban/{pilihan_jawaban}/toggle', [AdminPilihanJawabanController::class, 'toggleActive'])
            ->name('pilihan-jawaban.toggle');
        Route::resource('pilihan-jawaban', AdminPilihanJawabanController::class)
            ->parameters(['pilihan-jawaban' => 'pilihan_jawaban'])
            ->except(['show']);

        Route::get('/diagnoses', [AdminDiagnosisController::class, 'index'])->name('diagnoses.index');
        Route::get('/diagnoses/{diagnosis}', [AdminDiagnosisController::class, 'show'])->name('diagnoses.show');
    });
});
