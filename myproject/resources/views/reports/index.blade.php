@extends('layouts.app')

@section('content')
    <h1>Select an Exam for Reports</h1>
    
    @if($exams->isEmpty())
        <p>No exams available.</p>
    @else
        <ul>
            @foreach($exams as $exam)
                <li>
                    <a href="{{ route('reports.exam', $exam->id) }}">{{ $exam->title }}</a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
