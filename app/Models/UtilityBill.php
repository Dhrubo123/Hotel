<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityBill extends Model
{
    use HasFactory;
    protected $fillable = [
        'building_id',
        'floor_id',
        'tenant_id',
        'type',
        'previous_reading',
        'current_reading',
        'unit_used',
        'rate',
        'amount',
        'month',
        'year',
        'status'
    ];
    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function flat()
    {
        return $this->belongsTo(Room::class, 'flat_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
