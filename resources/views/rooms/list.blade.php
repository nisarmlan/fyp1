@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container mt-5">
        <h3>Room List</h3>
        {{-- Search and filter Bar --}}
        <form method="GET" action="{{ route('rooms.list') }}" class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="block" class="form-select">
                    <option value="">-- Select Block --</option>
                    @foreach($blocks as $id => $name)
                        <option value="{{ $id }}" {{ request('block') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="residency" class="form-select">
                    <option value="">-- Select Residency --</option>
                    @foreach($residencies as $id => $name)
                        <option value="{{ $id }}" {{ request('residency') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
        </form>


        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Block</th>
                <th>House No</th>
                <th>Room Type</th>
                <th>Status</th>
                <th>Slot</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rooms as $room)
                <tr>
                    <td>{{ $room->blockName }}</td>
                    <td>{{ $room->houseNo }}</td>
                    <td>{{ $room->roomTypeName }}</td>
                    <td>
                        <form action="{{ route('rooms.updateStatus', $room->id) }}" method="POST">
                            @csrf
                            <select name="room_status" onchange="this.form.submit()" class="form-select form-select-sm">
                                <option value="available" {{ strtolower($room->room_status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="unavailable" {{ strtolower($room->room_status) === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                            </select>
                        </form>
                    </td>

                    <td>{{ $room->slot }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No rooms found for this residency.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.footer')
@endsection
