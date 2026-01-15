<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;
use App\Livewire\ExamRunner;
use App\Models\TestSession;
use App\Http\Controllers\ExamResultPdfController;
use App\Http\Controllers\TestSessionExcelController;

Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Token psikotes
Route::get('/exam/{token}', [ExamController::class, 'index'])->name('exam.start');
Route::post('/exam/{token}/begin', [ExamController::class, 'begin'])->name('exam.begin');

// Livewire exam runner
Route::get('/exam/{token}/run', ExamRunner::class)->name('exam.run');

// Halaman hasil tes (dengan token)
Route::get('/exam/{token}/finished', function ($token) {
    $session = TestSession::where('token', $token)->firstOrFail();
    return view('exam.finished', compact('session'));
})->name('exam.finished');

// export
Route::get('/test-session/{session}/pdf', [ExamResultPdfController::class, 'download'])
    ->name('test-session.pdf');

Route::get('/test-sessions/excel', [TestSessionExcelController::class, 'download'])
    ->name('test-sessions.excel');


require __DIR__ . '/auth.php';
