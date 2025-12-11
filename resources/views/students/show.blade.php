@extends('layouts.app')

@section('content')
    <h1>Student #{{ $student->id }}</h1>
    <p><strong>Student Number:</strong> {{ $student->student_number }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>

    <p><a href="{{ url('student') }}">Back to all students</a></p>
@endsection
