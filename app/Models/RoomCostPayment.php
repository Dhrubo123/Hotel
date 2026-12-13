<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomCostPayment extends Model
{
    protected $table = 'room_cost_payments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'room_cost_id',
        'rent_rate',
        'paid_amount',
        'commission',
        'dewa',
        'ejari',
        'gas',
        'wifi',
        'electricity',
        'water',
        'month',
        'year',
    ];

    public function roomCost()
    {
        return $this->belongsTo(RoomCost::class, 'room_cost_id');
    }
}
