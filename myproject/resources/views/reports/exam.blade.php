@extends('layouts.app')

@section('content')
    <a href="{{ route('reports.index') }}">← Back to Exams</a>
    <h1>Exam Report: {{ $exam->title }}</h1>

    <h2>Leaderboard (Top 10)</h2>
    @if($leaderboard->isEmpty())
        <p>No attempts yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student Name</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaderboard as $index => $attempt)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ optional($attempt->user)->name ?? 'Unknown' }}</td>
                        <td>{{ $attempt->score }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>All Students Attended</h2>
    @if($attempts->isEmpty())
        <p>No students attended this exam.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Total Correct Answers</th>
                    <th>Total Wrong Answers</th>
                    <th>Total Skipped</th>
                    <th>Score</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attempts as $attempt)
                    <tr>
                        <td>{{ optional($attempt->user)->name ?? 'Unknown' }}</td>
                        <td>{{ $attempt->total_correct }}</td>
                        <td>{{ $attempt->total_wrong }}</td>
                        <td>{{ $attempt->total_skipped }}</td>
                        <td>{{ $attempt->score }}</td>
                        <td>
                            <a href="{{ route('reports.student', $attempt->id) }}" class="btn">View Result</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
