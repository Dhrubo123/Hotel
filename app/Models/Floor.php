<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Floor extends Model
{
    use GlobalStatus, SoftDeletes;

    protected $casts = [
        'images' => 'array',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->status == Status::ENABLE) {
            return '<span class="badge badge--success">Active</span>';
        }

        return '<span class="badge badge--danger">Inactive</span>';
    }

    public function units()
    {
        return $this->hasMany(Room::class, 'floor_id');
    }
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
