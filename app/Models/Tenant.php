<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\GlobalStatus;
use Illuminate\Notifications\Notifiable;

class Tenant extends Model
{
    use HasFactory;
    use GlobalStatus;
    use Notifiable;
    public function leases()
    {
        return $this->hasMany(Lease::class);
    }
    public function building()
    {
        return $this->belongsTo(Building::class, 'building_id');
    }
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
    public function routeNotificationForFcm()
    {
        return $this->fcm_token;
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }
    public function payments()
    {
        return $this->hasManyThrough(
            RentPayment::class, // The model we want to reach
            Booking::class,     // The "bridge" model
            'tenant_id',        // Foreign key on the Bookings table
            'booking_id',       // Foreign key on the RentPayments table
            'id',               // Local key on the Tenants table
            'id'                // Local key on the Bookings table
        );
    }
}
