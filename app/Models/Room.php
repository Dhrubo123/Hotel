<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use GlobalStatus;
    use HasFactory;

    protected $fillable = [
        // Basic Info
        'flat_name',
        'room_number',

        // Commercial
        'total_area',
        'rent_rate',
        'service_rate',
        'commission',
        'agreement_start_date',
        'agreement_end_date',

        // Meter
        'meter_name',
        'general_meter',
        'main_meter',

        // Owner & Relations
        'owner_id',
        'building_id',
        'agent_id',
        'floor_id',
        'room_type_id',

        // Structure
        'bedrooms',
        'bathrooms',
        'size_sqft',

        // Pricing
        'rent',

        // Media
        'slider_imgs',
        'featured_img',

        // Optional fields
        'max_guests',
        'document',

        // Flags & Status
        'is_featured',
        'is_partitioned',
        'status',

        // Rating
        'avg_rating',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function booked()
    {
        return $this->hasMany(BookedRoom::class, 'room_id');
    }
    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    public function building()
    {
        return $this->belongsTo(Building::class, 'building_id');
    }
    public function partitions()
    {
        return $this->hasMany(Partition::class, 'room_id');
    }
    public function partition()
    {
        return $this->hasMany(Partition::class, 'room_id');
    }

    public function getDisplayNameAttribute()
    {
        return $this->flat_name ?? $this->room_number;
    }
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }
    /**
     * Get all bookings associated with this room.
     */
    public function bookings()
    {
        // 'booked_rooms' is the pivot table connecting rooms and bookings
        return $this->belongsToMany(Booking::class, 'booked_rooms', 'room_id', 'booking_id')
            ->withPivot('status') // If you need to access pivot data
            ->latest();
    }

    /**
     * Optional: If you want to get payments directly through the bookings
     */
    public function payments()
    {
        return $this->hasManyThrough(
            RentPayment::class,
            Booking::class,
            'id',          // Secretly handled by the pivot usually, but if 
            // your system links payments to bookings, this bridge works.
            'booking_id',
            'id',
            'id'
        );
    }
    public function costs()
    {
        return $this->hasMany(RoomCost::class);
    }
    public function unit_bookings()
    {
        // Assuming your model for the unit_bookings table is named UnitBooking
        return $this->hasMany(\App\Models\UnitBooking::class, 'room_id');
    }
    public function monthlyCost()
    {
        return $this->hasOne(RoomCost::class, 'room_id');
    }
    public function roomCosts()
    {
        return $this->hasMany(RoomCost::class, 'room_id');
    }
}
