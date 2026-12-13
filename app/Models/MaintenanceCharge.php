<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class MaintenanceCharge extends Model
{
    use GlobalStatus;
    protected $fillable = [
        'room_id',
        'title',
        'amount',
        'due_date',
        'status'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
