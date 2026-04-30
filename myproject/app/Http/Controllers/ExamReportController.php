<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;

class ExamReportController extends Controller
{
    public function index()
    {
        $exams = Exam::all();
        return view('reports.index', compact('exams'));
    }

    public function examReport($exam_id)
    {
        $exam = Exam::findOrFail($exam_id);
        
        // All students who attended (with their attempt details)
        $attempts = ExamAttempt::with('user')->where('exam_id', $exam_id)->get();
        
        // Leaderboard: Top 10 students sorted by highest score
        $leaderboard = ExamAttempt::with('user')
            ->where('exam_id', $exam_id)
            ->orderBy('score', 'desc')
            ->take(10)
            ->get();

        return view('reports.exam', compact('exam', 'attempts', 'leaderboard'));
    }

    public function studentReport($attempt_id)
    {
        $attempt = ExamAttempt::with(['user', 'exam', 'answers.question'])->findOrFail($attempt_id);
        
        return view('reports.student', compact('attempt'));
    }
}
