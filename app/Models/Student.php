<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'studentID', 'email', 'phone','user_id'];

    public function bookings()
    {
        return $this->hasOne(Booking::class, 'studentID');
    }

    public function room()
    {
        return $this->hasOne(Room::class, 'studentID');
    }

    public function user()
    {
        // Student belongs to a user
        return $this->belongsTo(User::class);
    }

}
