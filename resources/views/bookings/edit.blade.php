<style>
</style>

<body>
<div class="container">

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('bookings.update', $booking->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Residency</th>
                                    <td>{{ $booking->room->residency ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td>RM {{ number_format($booking->room->price, 2) ?? 'N/A' }} / month</td>
                                </tr>
                                <tr>
                                    <th>Type of room</th>
                                    <td>{{ $booking->room->roomType ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Room number</th>
                                    <td>{{ $booking->room->roomNo ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Block</th>
                                    <td>{{ $booking->room->block ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Level</th>
                                    <td>{{ $booking->room->level ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                <div class="row">
                    <div class="col-md-6">
                        <h3>Special Requests</h3>
                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="disabilities" name="remarks" value="Disabilities"
                                    {{ $booking->remarks == 'Disabilities' ? 'checked' : '' }}>
                                <label class="form-check-label" for="disabilities">Disabilities</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="injuries" name="remarks" value="Injuries"
                                    {{ $booking->remarks == 'Injuries' ? 'checked' : '' }}>
                                <label class="form-check-label" for="injuries">Injuries</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="illness" name="remarks" value="Illness"
                                    {{ $booking->remarks == 'Illness' ? 'checked' : '' }}>
                                <label class="form-check-label" for="illness">Illness</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="group_booking" name="remarks" value="Group Booking"
                                    {{ $booking->remarks == 'Group Booking' ? 'checked' : '' }}>
                                <label class="form-check-label" for="group_booking">Group booking</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="no_remarks" name="remarks" value=""
                                    {{ empty($booking->remarks) ? 'checked' : '' }}>
                                <label class="form-check-label" for="no_remarks">No special request</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h3>Medical Documentation</h3>
                        <div class="form-group mb-3">
                            <label for="medical_img">Upload official medical report/letter:</label>
                            <input type="file" class="form-control" id="medical_img" name="medical_img" accept="image/*">
                            @if($booking->medical_img)
                                <div class="mt-2">
                                    <small class="text-muted">Current file:</small>
                                    <img src="{{ Storage::url($booking->medical_img) }}" alt="Medical document" class="img-thumbnail" style="max-height: 100px;">
                                    <a href="{{ Storage::url($booking->medical_img) }}" target="_blank" class="d-block">View full image</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Update Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

</script>

</body>
