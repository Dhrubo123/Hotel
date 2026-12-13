<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitBooking extends Model
{
    use HasFactory;
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}
