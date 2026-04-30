@extends('layouts.app')

@section('content')
    <a href="{{ route('reports.exam', $attempt->exam_id) }}">← Back to Exam Report</a>
    
    <h2>Student Report: {{ optional($attempt->user)->name ?? 'Unknown' }}</h2>
    <p>Exam: {{ optional($attempt->exam)->title ?? 'Unknown' }}</p>

    <!-- Summary Section (Top Overview) -->
    <div class="summary-box">
        <div class="summary-item">
            <strong>{{ $attempt->total_correct }}</strong>
            Total Correct
        </div>
        <div class="summary-item">
            <strong>{{ $attempt->total_wrong }}</strong>
            Total Wrong
        </div>
        <div class="summary-item">
            <strong>{{ $attempt->total_skipped }}</strong>
            Total Skipped
        </div>
        <div class="summary-item">
            <strong>{{ $attempt->score }}</strong>
            Final Score
        </div>
    </div>

    <!-- Question-wise Breakdown -->
    <h3>Question-wise Breakdown</h3>
    
    @if($attempt->answers->isEmpty())
        <p>No answers recorded for this attempt.</p>
    @else
        @foreach($attempt->answers as $index => $answer)
            @php
                $question = $answer->question;
            @endphp
            <div class="question-card">
                <p><strong>Q{{ $index + 1 }}:</strong> {{ $question->question ?? 'Question not found' }}</p>
                
                @if($question)
                    <div class="option">A) {{ $question->option_a }}</div>
                    <div class="option">B) {{ $question->option_b }}</div>
                    <div class="option">C) {{ $question->option_c }}</div>
                    <div class="option">D) {{ $question->option_d }}</div>
                    
                    <p>
                        Selected Answer: 
                        @if($answer->selected_option)
                            <strong>{{ $answer->selected_option }}</strong>
                            @if($answer->is_correct)
                                <span class="correct">(✔ Correct)</span>
                            @else
                                <span class="wrong">(✘ Wrong)</span>
                            @endif
                        @else
                            <em>Skipped</em>
                            <span class="wrong">(✘ Wrong)</span>
                        @endif
                    </p>
                    <p>Correct Answer: <strong>{{ $question->correct_option }}</strong></p>
                @endif
            </div>
        @endforeach
    @endif
@endsection
