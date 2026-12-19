<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cheque extends Model
{
    protected $fillable = [
        'booking_id',
        'cheque_number',
        'type',
        'bank_id',
        'lanlord_id',
        'image',
        'given_date',
        'pass_date',
        'tenant_id',
        'amount',
        'date',
        'status',
        'note'
    ];
    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function unitBooking()
    {
        return $this->belongsTo(UnitBooking::class, 'booking_id');
    }
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'landlord_id');
    }
}
