@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container" role="main">
        <h1>Student Details</h1>
        <dl>
            <dt>Name</dt>
            <dd>{{ $student->name ?? 'N/A' }}</dd>
            <dt>Student ID</dt>
            <dd>{{ $student->studentID ?? 'N/A' }}</dd>
            <dt>Email</dt>
            <dd>{{ $student->email ?? 'N/A' }}</dd>
            <dt>Phone</dt>
            <dd>{{ $student->phone ?? 'N/A' }}</dd>
            <dt>Joined On</dt>
            <dd>{{ $student->created_at ? $student->created_at->format('F j, Y') : 'N/A' }}</dd>
        </dl>
        <a href="{{ route('students.index') }}" class="back-link" aria-label="Back to Students List">← Back to Students List</a>
    </div>
@endsection
