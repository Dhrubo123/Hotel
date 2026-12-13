<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'booking_id',
        'room_id',
        'owner_id',
        'received_date',
        'month',
        'year',
        'payment_type',
        'receipt_account',
        'cheque_number',
        'amount',
        'voucher_no',
        'note',
    ];
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'tenant_id'); // Mapping tenant_id column to Owner model
    }
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
    public function unit_booking()
    {
        return $this->belongsTo(UnitBooking::class, 'booking_id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class, 'receipt_account');
    }
}
