<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class BookedRoom extends Model
{
    use GlobalStatus;
    protected $guarded = ['id'];
    protected $fillable = [
        'booking_id',
        'room_id',
        'room_type_id',
        'booked_for',
        'fare',
        'tax_charge',
        'partition_id',
        'cancellation_fee',
        'status',
    ];


    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }



    public function usedPremiumService()
    {
        return $this->hasMany(UsedPremiumService::class);
    }

    //scope
    public function scopeActive($query)
    {
        return $query->where('status', Status::ROOM_ACTIVE);
    }

    public function scopeCheckedOut($query)
    {
        return $query->where('status', Status::ROOM_CHECKOUT);
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', Status::ROOM_CANCELED);
    }


    public function statusBadge(): Attribute
    {
        $className = 'badge badge--';
        if ($this->status == Status::ROOM_ACTIVE) {
            $className .= 'success';
            $text = 'Booked';
        } elseif ($this->status == Status::ROOM_CANCELED) {
            $className .= 'danger';
            $text = 'Canceled';
        } elseif ($this->status == Status::ROOM_CHECKOUT) {
            $className .= 'dark';
            $text = 'Checked Out';
        } else {
            $className .= 'warning';
            $text = 'Booking Request';
        }

        return new Attribute(
            get: fn() => "<span class='$className'>" . trans($text) . "</span>",
        );
    }
    public function rooms()
    {
        return $this->belongsTo(Room::class, 'room_id', 'id');
    }
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    // You might also need the RoomType relationship here
    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }
    public function partition()
    {
        return $this->belongsTo(Partition::class);
    }
}
