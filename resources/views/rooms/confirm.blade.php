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
        <li class="active">Confirm Application</li>
        <li>Payment</li>
        <li>Result</li>
    </ul>

    <div>
        <div class="card" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20;">
            <form id="room-application-form" action="{{ route('rooms.form2') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <input type="hidden" name="residency" id="residency" class="form-control" value="{{ $residency }}" readonly>
                    <input type="hidden" name="block" id="block" class="form-control" value="{{ $block }}" readonly>
                </div>
                <div class="form-group">
                    <input type="hidden" name="room_type" id="room_type" class="form-control" value="{{ $room_type }}" readonly>
                </div>
                <div class="form-group">
                    <input type="hidden" name="special_request" id="special_request" class="form-control" value="{{ $special_request }}" readonly>
                </div>
                <div class="form-group">
                    <input type="hidden" name="group_size" id="group_size" class="form-control" value="{{ $group_size }}" readonly>
                </div>
                <div class="form-group">
                    <input type="hidden" name="filename" id="filename" class="form-control" value="{{ $filename }}" readonly>
                </div>


                <div class="form-group">
                    <label for="level">Level:</label>
                    <select name="level" id="level" class="form-control" required>
                        <option value="" disabled selected>Select a level</option>
                        @foreach ($level as $lvl)
                        <option value="{{ $lvl->level }}">Level {{ $lvl->level }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="house-dropdown" style="display: none;">
                    <label for="house">House:</label>
                    <select name="house" id="house" class="form-control" required>
                        <option value="" disabled selected>Select a house</option>
                    </select>
                </div>

                <div class="form-group" id="room-option-dropdown" style="display: none;">
                    <label for="room_option">Room:</label>
                    <select name="room_option" id="room_option" class="form-control" required>
                        <option value="" disabled selected>Select a room</option>
                    </select>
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
            const levelDropdown = document.getElementById('level');
            const houseDropdown = document.getElementById('house');
            const roomOptionDropdown = document.getElementById('room_option');
            const houseDropdownContainer = document.getElementById('house-dropdown');
            const roomOptionDropdownContainer = document.getElementById('room-option-dropdown');
            const blockId = "{{ $block }}"; // Get blockId from the passed data

            levelDropdown.addEventListener('change', function() {
                const selectedLevel = this.value;

                if (selectedLevel) {
                    // Show loading state
                    houseDropdown.innerHTML = '<option value="" disabled selected>Loading...</option>';
                    houseDropdownContainer.style.display = 'block';

                    // Make AJAX request to fetch houses
                    fetch(`/get-house/${selectedLevel}/${blockId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Populate the house dropdown
                            houseDropdown.innerHTML = '<option value="" disabled selected>Select a house</option>';
                            data.forEach(house => {
                                const option = document.createElement('option');
                                option.value = house.id; // Use house ID as the value
                                option.textContent = house.houseNo; // Display house name
                                houseDropdown.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching houses:', error);
                            houseDropdown.innerHTML = '<option value="" disabled selected>Error loading houses</option>';
                        });
                } else {
                    houseDropdownContainer.style.display = 'none';
                    roomOptionDropdownContainer.style.display = 'none';
                }
            });

            houseDropdown.addEventListener('change', function() {

                const selectedLevel = this.value;
                const houseId = houseDropdown.value;

                if (selectedLevel && houseId) {
                    // Show loading state
                    roomOptionDropdown.innerHTML = '<option value="" disabled selected>Loading...</option>';
                    roomOptionDropdownContainer.style.display = 'block';

                    // Make AJAX request to fetch room options
                    fetch(`/get-room-option/${houseId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Populate the room option dropdown
                            roomOptionDropdown.innerHTML = '<option value="" disabled selected>Select a room</option>';
                            data.forEach(room => {
                                const option = document.createElement('option');
                                option.value = room.id;
                                option.textContent = room.count + '-' + room.room_type + ' : ' + room.slot + ' slots available';
                                roomOptionDropdown.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching room options:', error);
                            roomOptionDropdown.innerHTML = '<option value="" disabled selected>Error loading rooms</option>';
                        });
                } else {
                    roomOptionDropdownContainer.style.display = 'none';
                }
            });
        });
    </script>

</div>

<br>
@include('partials.footer')
@endsection
