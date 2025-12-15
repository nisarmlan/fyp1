<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['roomNo', 'roomType', 'residency', 'block', 'price', 'room_status', 'studentID'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID');
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }
}
