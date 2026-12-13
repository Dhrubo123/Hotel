<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    use GlobalStatus;
    public function roomTypes()
    {
        return $this->belongsToMany(
            RoomType::class,
            'room_type_amenities',
            'amenity_id',
            'room_type_id'
        );
    }
}
