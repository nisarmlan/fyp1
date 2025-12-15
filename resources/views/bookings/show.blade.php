@extends('layouts.app')
@include('partials.navbar')

@section('content')
    <div class="container" style="padding-bottom: 100px;">
        @if ($bookings->isEmpty())
            <div class="alert alert-warning text-center">
                <p>No bookings found.</p>
            </div>
        @else
            @foreach ($bookings as $booking)
                <div class="card mb-4" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px;">
                    <div class="card-header text-white" style="background-color: #007bff; border-radius: 10px 10px 0 0;">
                        <h4 class="mb-0">Booking Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Booking ID:</strong>
                                <p>{{ $booking->booking_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Booking Status:</strong>
                                <p class="{{ $booking->booking_status === 'approve' ? 'text-success' : 'text-danger' }}">
                                    {{ ucfirst($booking->booking_status) }}
                                </p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Transaction ID:</strong>
                                <p>{{ $booking->transaction_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Order ID:</strong>
                                <p>{{ $booking->order_id }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Booking Date:</strong>
                                <p>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>House No:</strong>
                                <p>{{ $booking->houseNo }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Room Type:</strong>
                                <p>{{ $booking->room_type }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Block:</strong>
                                <p>{{ $booking->block }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Student Name:</strong>
                                <p>{{ $booking->student_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Student Email:</strong>
                                <p>{{ $booking->student_email }}</p>
                            </div>
                        </div>

                        @if($booking->medical_img != null)
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Speciality:</strong>
                                    <p>{{ $booking->remarks }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>File:</strong>
                                    @if($booking->medical_img)
                                        <a href="{{ asset('upload/medical_img/' . basename($booking->medical_img)) }}" target="_blank" download>
                                            Download Medical Report
                                        </a>
                                    @else
                                        <span>No file uploaded</span>
                                    @endif
                                </div>
                            </div>
                        @endif


                    </div>
                </div>
            @endforeach
        @endif
    </div>
    @include('partials.footer')
@endsection
