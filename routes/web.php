<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;
use App\Livewire\ExamRunner;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/exam/{token}', [ExamController::class, 'index'])->name('exam.start');
Route::post('/exam/{token}/begin', [ExamController::class, 'begin'])->name('exam.begin');

Route::get('/exam/{token}/run', function ($token) {
})->name('exam.run');

// livewire
Route::get('/exam/{token}/run', ExamRunner::class)->name('exam.run');
Route::view('/exam-finished', 'exam.finished')->name('exam.finished');

require __DIR__.'/auth.php';
