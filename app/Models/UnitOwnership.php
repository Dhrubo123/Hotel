<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\GlobalStatus;

class UnitOwnership extends Model
{
    use HasFactory;
    use GlobalStatus;
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
