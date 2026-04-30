<?php

use App\Http\Controllers\ExamReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExamReportController::class, 'index'])->name('home');

Route::get('/reports', [ExamReportController::class, 'index'])->name('reports.index');
Route::get('/reports/exam/{exam_id}', [ExamReportController::class, 'examReport'])->name('reports.exam');
Route::get('/reports/student/{attempt_id}', [ExamReportController::class, 'studentReport'])->name('reports.student');
