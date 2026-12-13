<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extend extends Model
{
    protected $fillable = [
        'booking_id',
        'check_in',
        'check_out',
        'booking_fare',
        'status',
        'created_by'
    ];

    /**
     * Relationship: Extend belongs to a Booking.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
