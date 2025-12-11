@extends('layouts.app') {{-- or use simple html head if no layout --}}

@section('content')
    <h1>All Students</h1>

    @if($students->isEmpty())
        <p>No students found.</p>
    @else
        <ul>
            @foreach($students as $student)
                <li>
                    <a href="{{ url('student/'.$student->id) }}">
                        {{ $student->student_number }} - {{ $student->name }} ({{ $student->email }})
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
