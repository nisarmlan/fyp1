@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container">
        <h1>Edit Student Information</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" id="name" name="name" class="form-control"
                       value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="studentID" class="form-label">Student ID</label>
                <input type="text" id="studentID" name="studentID" class="form-control"
                       value="{{ old('studentID', $student->studentID) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control"
                       value="{{ old('phone', $student->phone) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    @include('partials.footer')
@endsection
