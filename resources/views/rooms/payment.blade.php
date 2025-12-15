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
        <li class="active">Payment</li>
        <li>Result</li>
    </ul>

    <div>
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
            <form id="room-application-form" action="{{ route('payment.pay') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="residency">Residency:</label>
                    <input type="text" name="residency" id="residency" class="form-control" value="{{ $res_name->name }}" readonly>
                    <div class="form-group"></div>
                    <label for="block">Block:</label>
                    <input type="text" name="block" id="block" class="form-control" value="{{ $block_name->name }}" readonly>
                </div>
                <div class="form-group">
                    <label for="room_type">Room Type:</label>
                    <input type="text" name="room_type" id="room_type" class="form-control" value="{{ $rt_name->name }}" readonly>
                </div>
                <div class="form-group">
                    <label for="special_request">Special Request:</label>
                    <input type="text" name="special_request" id="special_request" class="form-control" value="{{ $special_request }}" readonly>
                </div>
                <!-- <div class="form-group">
                    <label for="group_size">Group Size:</label>
                    <input type="text" name="group_size" id="group_size" class="form-control" value="{{ $group_size }}" readonly>
                </div> -->
                <div class="form-group">
                    <label for="filename">Medical Report File Name:</label>
                    <input type="text" name="filename" id="filename" class="form-control" value="{{ $filename }}" readonly>
                </div>
                <div class="form-group">
                    <label for="house_name">House No:</label>
                    <input type="text" name="house_name" id="house_name" class="form-control" value="{{ $house_name }}" readonly>
                </div>
                <div class="form-group">
                    <input type="hidden" name="room_option" id="room_option" class="form-control" value="{{ $room_option }}" readonly>
                </div>

                <div class="form-group">
                    <input type="hidden" name="house_id" id="house_id" class="form-control" value="{{ $houseId }}" readonly>
                </div>

                <h3 class="text-center mt-4">Transaction Detail</h3>
                <div class="table-responsive">
                    <table class="table table-bordered text-center mt-3">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Student Ledger Payment</td>
                                <td>MYR250.00</td>
                            </tr>
                            <tr>
                                <td>Bank Charges</td>
                                <td>MYR1.00</td>
                            </tr>
                            <tr>
                                <td>GST</td>
                                <td>RM0.00</td>
                            </tr>
                            <tr>
                                <td><strong>Total</strong></td>
                                <td><strong>RM251.00</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Payment Method Section -->
                <div class="text-center mt-4">
                    <p><strong>Payment Method via FPX</strong></p>
                    <img src="{{ asset('images/fpx_logo.png') }}" alt="FPX Payment" style="max-width: 100%; height: auto;">
                </div>

                <!-- Click to Pay Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success">Click to Pay</button>
                </div>







            </form>
        </div>
    </div>

    <div>

    </div>



</div>

<br>
@include('partials.footer')
@endsection
