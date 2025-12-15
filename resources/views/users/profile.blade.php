@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container">
        <h1>Your Profile</h1>

        <div class="card p-4">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong>
                {{ $user->student->phone ?? $user->staff->phone ?? 'N/A' }}
            </p>
        </div>

        <!-- Edit button -->
        <a href="{{ route('users.edit-profile') }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i> Edit Profile
        </a>
    </div>

    @include('partials.footer')
@endsection
