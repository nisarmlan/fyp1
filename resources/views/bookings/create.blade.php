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

    .progressbar li.active + li:after {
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

    @if(session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
    @endif



    <div class="container" style="padding-bottom: 100px;">

        <ul class="progressbar">
            <li class="active">Room Application</li>
            <li>Confirm Application</li>
            <li>Payment</li>
            <li>Result</li>
        </ul>

        <div>
            <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
                <form id="room-application-form" action="{{ route('rooms.form') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <!-- Residency -->
                    <!-- Residency -->
                    <div class="form-group">
                        <label for="residency">Residency:</label>
                        <div class="radio-options" required>
                            @foreach($residencies as $residency)
                                <label>
                                    <input type="radio" name="residency" value="{{ $residency->id }}" required>
                                    {{ $residency->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Block -->
                    <div class="form-group">
                        <label for="block">Block:</label>
                        <select name="block" id="block" required>
                            <option value="" disabled selected>Select a block</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="room_type">Type of Room:</label>
                        <select name="room_type" id="room_type" required>
                            <option value="" disabled selected>Select a room type</option>
                            <!-- @foreach ($roomTypes as $roomType)
                                <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>

                            @endforeach -->
                        </select>
                    </div>

                    <!-- Special Request -->
                    <div class="form-group">
                        <label for="special-request">Special Request:</label>
                        <div class="radio-options">
                            <label><input type="radio" name="special_request" value="" required> None</label>
                            <label><input type="radio" name="special_request" value="Disabilities"> Disabilities</label>
                            <label><input type="radio" name="special_request" value="Injuries"> Injuries</label>
                            <label><input type="radio" name="special_request" value="Illness"> Illness</label>
                            <!-- <label><input type="radio" name="special_request" value="Group Booking"> Group Booking</label> -->
                        </div>
                    </div>

                    <div id="group-booking-field" class="form-group" style="display: none;">
                        <label for="group-size">How many persons?</label>
                        <input type="number" name="group_size" id="group-size" class="form-control" min="1"
                               placeholder="Enter number of persons">
                    </div>

                    <!-- Upload -->
                    <div class="form-group" id="medical_report_field" style="display: none;">
                        <label for="medical_report">Please upload official medical report/letter:</label>
                        <input type="file" name="medical_report" id="medical_report">
                    </div>
                    @if($check == 0)
                        <div class="row mt-3 float-end">
                            <div class="col-6 ">
                                <button type="submit" class="btn btn-primary next-step">Next</button>
                            </div>
                        </div>
                    @endIf

                </form>
            </div>

        </div>

        <div>

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const specialRequestRadios = document.querySelectorAll('input[name="special_request"]');
                const medicalReportField = document.getElementById('medical_report_field');
                const medicalReportInput = document.getElementById('medical_report');

                specialRequestRadios.forEach(radio => {
                    radio.addEventListener('change', function () {
                        if (this.value !== '') {
                            medicalReportField.style.display = 'block';
                            medicalReportInput.required = true; // Make required
                        } else {
                            medicalReportField.style.display = 'none';
                            medicalReportInput.required = false; // Remove required
                            medicalReportInput.value = ''; // Optionally clear the file input
                        }
                    });
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const residencyRadios = document.querySelectorAll('input[name="residency"]');
                const blockDropdown = document.getElementById('block');
                const roomDropdown = document.getElementById('room_type');


                residencyRadios.forEach(radio => {
                    radio.addEventListener('change', function () {
                        const residencyId = this.value;

                        // Clear the current options
                        blockDropdown.innerHTML = '<option value="" disabled selected>Loading...</option>';

                        // Make an AJAX request to fetch blocks based on residency
                        fetch(`/get-blocks/${residencyId}`)
                            .then(response => response.json())
                            .then(data => {
                                // Populate the dropdown with the fetched blocks
                                blockDropdown.innerHTML = '<option value="" disabled selected>Select a block</option>';
                                data.forEach(block => {
                                    const option = document.createElement('option');
                                    option.value = block.id;
                                    option.textContent = block.name;
                                    blockDropdown.appendChild(option);
                                });
                            })
                            .catch(error => {
                                console.error('Error fetching blocks:', error);
                                blockDropdown.innerHTML = '<option value="" disabled selected>Error loading blocks</option>';
                            });
                    });
                });

                blockDropdown.addEventListener('change', function () {
                    const residencyId = document.querySelector('input[name="residency"]:checked')?.value;
                    const blockId = this.value;

                    if (!residencyId || !blockId) {
                        console.error('Residency or block not selected');
                        return;
                    }

                    // Clear the room dropdown
                    roomDropdown.innerHTML = '<option value="" disabled selected>Loading rooms...</option>';

                    // Fetch rooms based on residency and block
                    fetch(`/get-rooms/${residencyId}/${blockId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Populate the room dropdown
                            roomDropdown.innerHTML = '<option value="" disabled selected>Select a room type</option>';
                            data.forEach(roomType => {
                                const option = document.createElement('option');
                                option.value = roomType.id; // Set the value to the room type ID
                                option.textContent = roomType.name; // Set the display text to the room type name
                                roomDropdown.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching rooms:', error);
                            roomDropdown.innerHTML = '<option value="" disabled selected>Error loading rooms</option>';
                        });
                });
            });
        </script>


    </div>

    <br>
    @include('partials.footer')
@endsection
