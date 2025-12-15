@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container">
        <h1>List of Bookings</h1>
        {{-- Search and Filter Bar --}}
        <form method="GET" action="{{ route('bookings.index') }}" class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email or transaction ID..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="block" class="form-select">
                    <option value="">-- Select Block --</option>
                    @foreach($blocks as $block)
                        <option value="{{ $block->id }}" {{ request('block') == $block->id ? 'selected' : '' }}>
                            {{ $block->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="residency" class="form-select">
                    <option value="">-- Select Residency --</option>
                    @foreach($residencies as $residency)
                        <option value="{{ $residency->id }}" {{ request('residency') == $residency->id ? 'selected' : '' }}>
                            {{ $residency->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
        </form>


    @if ($bookings->isEmpty())
            <p>No bookings found.</p>
        @else
            <table class="table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>House</th>
                    <th>Room</th>
                    <th>Booking Status</th>
                    @if (Auth::user()->role === 'staff' || Auth::user()->role === 'student')
                        <th>Actions</th>
                    @endif

                </tr>
                </thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $booking->student_name }}</td>
                        <td>{{ $booking->houseNo }}</td>
                        <td>{{ $booking->room_type }}</td>

                        <td>{{ $booking->booking_status }}</td>
                        <td>
                            @if (Auth::user()->role === 'staff')
                                <a href="{{ route('bookings.show', $booking->booking_id) }}" class="btn btn-info btn-sm">View</a>
                                <form action="{{ route('bookings.destroy', $booking->booking_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @elseif (Auth::user()->role === 'student')
                                <a href="{{ route('bookings.show', $booking->booking_id) }}" class="btn btn-info btn-sm">View</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @include('partials.footer')
@endsection

