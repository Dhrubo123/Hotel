<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomCost extends Model
{

    protected $fillable = [
        'room_id',
        'ejari',
        'gas',
        'wifi',
        'electricity',
        'water',
        'month',
        'year',
        'total_area',
        'rent_rate',
        'service_rate',
        'commission',
        'dewa'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
