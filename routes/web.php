<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/docs/system', DocumentationController::class)->name('docs.system');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:universitas')->group(function (): void {
        Route::post('/periods', [PeriodController::class, 'store'])->name('periods.store');
        Route::get('/periods', [PeriodController::class, 'index'])->name('periods.index');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::get('/criteria', [CriterionController::class, 'index'])->name('criteria.index');
        Route::post('/criteria', [CriterionController::class, 'store'])->name('criteria.store');
        Route::put('/criteria/{criterion}', [CriterionController::class, 'update'])->name('criteria.update');
        Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');
    });

    Route::middleware('role:wd3')->group(function (): void {
        Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/{result}', [ApprovalController::class, 'store'])->name('approvals.store');
    });
});

require __DIR__.'/auth.php';
