<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeBill extends Model
{
    protected $fillable = [
        'building_id',
        'floor_id',
        'tenant_id',
        'owner_id',
        'bill_date',
        'bill_month',
        'bill_year',
        'income_type',
        'amount',
        'note',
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

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
