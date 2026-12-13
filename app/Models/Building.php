<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Building extends Model
{
    use SoftDeletes;
    use GlobalStatus;
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'division',
        'zip',
        'country',
        'owner_name',
        'makani_number',
        'plot_no',
        'dm_no',
        'area',
        'developer_name',
        'construction_year',
        'total_floors',
        'total_units',
        'total_area',
        'total_land_area',
        'lift_count',
        'parking_floors',
        'images',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
    ];
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
    public function floors()
    {
        return $this->hasMany(Floor::class, 'building_id');
    }
}
