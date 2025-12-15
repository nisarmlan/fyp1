@extends('layouts.app')
<style>
    .progressbar {
        counter-reset: step;
    }

    .progressbar li {
        list-style-type: none;
        float: left;
        width: 25%;
        position: relative;
        text-align: center;
    }

    .progressbar li:before {
        content: counter(step);
        counter-increment: step;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border: 1px solid #ddd;
        display: block;
        text-align: center;
        margin: 0 auto 10px auto;
        border-radius: 50%;
        background-color: white;
    }

    .progressbar li:after {
        content: '';
        position: absolute;
        width: 100%;
        height: 1px;
        background-color: #ddd;
        top: 15px;
        left: -50%;
        z-index: -1;
    }

    .progressbar li:first-child:after {
        content: none;
    }

    .progressbar li.active {
        color: #13357b;
    }

    .progressbar li.active:before {
        border-color: #13357b;
    }

    .progressbar li.active+li:after {
        background-color: #13357b;
    }

    .step-content {
        display: none;
    }

    .step-content.active {
        display: block;
    }

    .form-group {
        margin-bottom: 15px;
        text-align: left;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-group input[type="radio"],
    .form-group select,
    .form-group input[type="file"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .form-group input[type="radio"] {
        width: auto;
        margin-right: 10px;
    }

    .form-group .radio-options {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .form-group button {
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    .form-group button:hover {
        background-color: #0056b3;
    }
</style>
@include('partials.navbar')

@section('content')

<div class="container" style="padding-bottom: 100px;">

    <ul class="progressbar">
        <li>Room Application</li>
        <li>Confirm Application</li>
        <li>Payment</li>
        <li class="active">Result</li>
    </ul>

    <div>
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
            <div class="card text-center" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
                @if (session('status') === 'success')
                <h2 class="text-success">Payment Successful!</h2>
                <p>Your booking has been confirmed. Thank you for your payment.</p>
                <div class="text-center">
                    <img src="{{ asset('images/success.png') }}" alt="Success" class="center-image">
                </div>
                @else
                <h2 class="text-danger">Payment Failed</h2>
                <p>Unfortunately, your payment was not successful. Please try again.</p>
                <div class="text-center">
                    <img src="{{ asset('images/failure.png') }}" alt="Failure" class="center-image">
                </div>
                <a href="{{ route('rooms.create') }}" class="btn btn-primary mt-3">Rebook and Pay</a>
                @endif
            </div>
        </div>
    </div>

    <div>

    </div>



</div>

<br>
@include('partials.footer')
@endsection
