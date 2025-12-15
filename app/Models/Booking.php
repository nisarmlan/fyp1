<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable =['studentID','roomID','checkInDate','checkOutDate', 'booking_status', 'remarks', 'medical_img'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function staff()
    {
        return $this->belongsTo(Room::class);
    }
}
