@extends('layouts.app')
@include('partials.navbar')

@section('content')

<div class="container" style="padding-bottom: 100px;">

    <ul class="progressbar">
        <li>Room Application</li>
        <li class="active">Confirm Applications</li>
        <li>Payment</li>
        <li>Result</li>
    </ul>

    <div>
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
            <form id="room-application-form">
                @csrf
                <!-- Residency -->
                <div class="form-group">
                    <label for="residency">Residency:</label>
                    <div class="radio-options" required>
                        <label><input type="radio" name="residency" value="1" required id="residency-1"> Amanah</label>
                        <label><input type="radio" name="residency" value="2" id="residency-2"> Cendekiawan</label>
                        <label><input type="radio" name="residency" value="3" id="residency-3"> Murni</label>
                        <label><input type="radio" name="residency" value="4" id="residency-4"> Ilmu</label>
                    </div>
                </div>

                <!-- Block -->
                <div class="form-group">
                    <label for="block">Block:</label>
                    <select name="block" id="block" required>
                        <option value="" disabled selected>Select a block</option>
                    </select>
                </div>

                <!-- Type of Room -->
                <div class="form-group">
                    <label for="room-type">Type of Room:</label>
                    <select name="room_type" id="room-type" required>
                        <option value="" disabled selected>Select a room type</option>
                        <option value="Superior Sharing">Superior Sharing</option>
                        <option value="Deluxe Sharing">Deluxe Sharing</option>
                        <option value="Superior Single">Superior Single</option>
                        <option value="Deluxe Single">Deluxe Single</option>
                        <option value="Premium Single">Premium Single</option>
                    </select>
                </div>

                <!-- Special Request -->
                <div class="form-group">
                    <label for="special-request">Special Request:</label>
                    <div class="radio-options">
                        <label><input type="radio" name="special_request" value="None" required> None</label>
                        <label><input type="radio" name="special_request" value="Disabilities"> Disabilities</label>
                        <label><input type="radio" name="special_request" value="Injuries"> Injuries</label>
                        <label><input type="radio" name="special_request" value="Illness"> Illness</label>
                        <!-- <label><input type="radio" name="special_request" value="Group Booking"> Group Booking</label> -->
                    </div>
                </div>

                <div id="group-booking-field" class="form-group" style="display: none;">
                    <label for="group-size">How many persons?</label>
                    <input type="number" name="group_size" id="group-size" class="form-control" min="1" placeholder="Enter number of persons">
                </div>

                <!-- Upload -->
                <div class="form-group" id="medical_report_field" style="display: none;">
                    <label for="medical-report">Please upload official medical report/letter:</label>
                    <input type="file" name="medical_report" id="medical-report">
                </div>

                <div class="row mt-3 float-end">

                    <div class="col-6 ">
                        <button type="submit" class="btn btn-primary next-step">Next</button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const specialRequestRadios = document.querySelectorAll('input[name="special_request"]');
            const groupBookingField = document.getElementById('medical_report_field');

            specialRequestRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value !== 'None') {
                        groupBookingField.style.display = 'block'; // Show the field
                    } else {
                        groupBookingField.style.display = 'none'; // Hide the field
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const residencyRadios = document.querySelectorAll('input[name="residency"]');
            const blockDropdown = document.getElementById('block');

            residencyRadios.forEach(radio => {
                radio.addEventListener('change', function() {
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
        });
    </script>



</div>

<br>
@include('partials.footer')
@endsection
