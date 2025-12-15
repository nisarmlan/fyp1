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

<div class="container" style="padding-bottom: 100px;"> <!-- Add padding-bottom -->
    <ul class="progressbar">
        <li class="active" id="step-1-tab">Room Application</li>
        <li id="step-2-tab">Confirm Application</li>
        <li id="step-3-tab">Payment</li>
        <li id="step-4-tab">Result</li>
    </ul>

    <!-- Step 1: Room Application -->
    <div class="step-content active" id="step-1">
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
            <form id="room-application-form">
                @csrf
                <!-- Residency -->
                <div class="form-group">
                    <label for="residency">Residency:</label>
                    <div class="radio-options">
                        <label><input type="radio" name="residency" value="Amanah" required> Amanah</label>
                        <label><input type="radio" name="residency" value="Cendekiawan"> Cendekiawan</label>
                        <label><input type="radio" name="residency" value="Murni"> Murni</label>
                        <label><input type="radio" name="residency" value="Ilmu"> Ilmu</label>
                    </div>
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

                <!-- Block -->
                <div class="form-group">
                    <label for="block">Block:</label>
                    <select name="block" id="block" required>
                        <option value="" disabled selected>Select a block</option>
                        <option value="Murni 1">Murni 1</option>
                        <option value="Murni 2">Murni 2</option>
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
                        <label><input type="radio" name="special_request" value="Group Booking"> Group Booking</label>
                    </div>
                </div>

                <!-- Upload -->
                <div class="form-group">
                    <label for="medical-report">Please upload official medical report/letter:</label>
                    <input type="file" name="medical_report" id="medical-report" required>
                </div>
            </form>
        </div>
        <div class="row mt-3 float-end">

            <div class="col-6 ">
                <button class="btn btn-primary next-step" data-next="step-2">Next</button>
            </div>
        </div>
    </div>

    <!-- Step 2: Confirm Application -->
    <div class="step-content" id="step-2">
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">

            <h3>Confirm Your Application</h3>
            <div id="confirmation-details"></div>
            <div class="row float-end">
                <div class="row mt-3">
                    <div class="col-6 text-start">
                        <button class="btn btn-warning previous-step" data-previous="step-1">Back</button>
                    </div>
                    <div class="col-6 text-end">
                        <button class="btn btn-primary next-step" data-next="step-3">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 3: Payment -->
    <div class="step-content" id="step-3">
        <h3>Payment Details</h3>
        <!-- Add payment form or details here -->
        <div class="row float-end">
            <div class="row mt-3">
                <div class="col-6 text-start">
                    <button class="btn btn-warning previous-step" data-previous="step-2">Back</button>
                </div>
                <div class="col-6 text-end">
                    <button class="btn btn-primary next-step" data-next="step-4">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 4: Result -->
    <div class="step-content" id="step-4">
        <h3>Application Result</h3>
        <!-- Add result details here -->
        <div class="row float-end">
            <div class="col-6">
                <button class="btn btn-warning previous-step" data-previous="step-3">Back</button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nextButtons = document.querySelectorAll('.next-step');
        const previousButtons = document.querySelectorAll('.previous-step');
        const steps = document.querySelectorAll('.step-content');
        const progressTabs = document.querySelectorAll('.progressbar li');

        nextButtons.forEach(button => {
            button.addEventListener('click', function() {
                const nextStep = this.getAttribute('data-next');
                if (nextStep === 'step-2') {
                    populateConfirmationDetails();
                }
                changeStep(nextStep);
            });
        });

        previousButtons.forEach(button => {
            button.addEventListener('click', function() {
                const previousStep = this.getAttribute('data-previous');
                changeStep(previousStep);
            });
        });

        function changeStep(stepId) {
            steps.forEach(step => {
                step.classList.remove('active');
            });
            progressTabs.forEach(tab => {
                tab.classList.remove('active');
            });

            document.getElementById(stepId).classList.add('active');
            document.getElementById(`${stepId}-tab`).classList.add('active');
        }

        function populateConfirmationDetails() {
            const form = document.getElementById('room-application-form');
            const formData = new FormData(form);
            const confirmationDetails = document.getElementById('confirmation-details');
            confirmationDetails.innerHTML = `
                <p><strong>Residency:</strong> ${formData.get('residency')}</p>
                <p><strong>Type of Room:</strong> ${formData.get('room_type')}</p>
                <p><strong>Block:</strong> ${formData.get('block')}</p>
                <p><strong>Special Request:</strong> ${formData.get('special_request')}</p>
                <p><strong>Medical Report:</strong> ${formData.get('medical_report').name}</p>
            `;
        }
    });
</script>

@include('partials.footer')
@endsection
