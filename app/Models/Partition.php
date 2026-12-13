<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partition extends Model
{
    use GlobalStatus;
    use HasFactory;
    protected $guarded = ['id'];

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
    public function booked()
    {
        // Replace 'BookedRoom' with your actual booking model name
        // Ensure the foreign key matches your database (e.g., 'partition_id')
        return $this->hasMany(BookedRoom::class, 'partition_id');
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'partition_id');
    }
}
