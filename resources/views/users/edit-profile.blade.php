@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container">
        <h2>Edit Profile</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('users.update-profile') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" readonly class="form-control" value="{{ Auth::user()->name }}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" readonly class="form-control" value="{{ Auth::user()->email }}">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" @error('phone') is-invalid @enderror"
                    value="{{ old('phone', Auth::user()->student->phone ?? Auth::user()->staff->phone ?? '') }}" required>

                @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
    @include('partials.footer')
@endsection
