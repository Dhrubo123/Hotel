<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentPayment extends Model
{
    use HasFactory;
    protected $fillable = [
        'booking_id',
        'lease_id',
        'payment_month',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_id',
        'status'
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
