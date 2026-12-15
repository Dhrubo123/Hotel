<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Booking extends Model
{
    use GlobalStatus;

    public const DUE_EXPRESSION = '(COALESCE(booking_fare, 0) - COALESCE(security_deposit, 0) - COALESCE(paid_amount, 0))';

    protected $fillable = [
        'booking_number',
        'user_id',
        'check_in',
        'check_out',
        'guest_details',
        'tax_charge',
        'booking_fare',
        'service_cost',
        'extra_charge',
        'extra_charge_subtracted',
        'paid_amount',
        'cancellation_fee',
        'refunded_amount',
        'key_status',
        'status',
        'partition_id',
        'checked_in_at',
        'checked_out_at',
    ];


    protected $casts = [
        'guest_details' => 'object',
        'checked_out_at' => 'datetime'
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class, 'tenant_id');
    }

    public function tenancyContract()
    {
        return $this->hasOne(TenancyContract::class);
    }

    public function bookingRequest()
    {
        return $this->hasOne(BookingRequest::class);
    }

    public function approvedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'approve_booking_request');
    }

    public function bookedBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'book_room');
    }

    public function checkedOutBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'checked_out');
    }

    public function canceledBy()
    {
        return $this->hasOne(BookingActionHistory::class)->where('remark', 'cancel_booking');
    }

    public function bookedRooms()
    {
        return $this->hasMany(BookedRoom::class, 'booking_id', 'id');
    }


    public function activeBookedRooms()
    {
        return $this->hasMany(BookedRoom::class, 'booking_id')->where('status', Status::ROOM_ACTIVE);
    }

    public function usedPremiumService()
    {
        return $this->hasMany(UsedPremiumService::class);
    }

    public function payments()
    {
        return $this->hasMany(PaymentLog::class, 'booking_id', 'id');
    }
    public function rentPayments()
    {
        // 'booking_id' is the foreign key in the rent_payments table
        return $this->hasMany(RentPayment::class, 'booking_id');
    }

    //scope
    public function scopeActive($query)
    {
        return $query->where('status', Status::BOOKING_ACTIVE);
    }

    public function scopeCheckedOut($query)
    {
        return $query->where('status', Status::BOOKING_CHECKOUT);
    }

    public function scopeDelayedCheckout($query)
    {
        $query->active()->where(function ($booking) {
            $booking->where(function ($booking) {
                $booking->whereRaw('DATE(COALESCE(final_check_out, check_out)) < ?', [now()->toDateString()]);
            })->orWhere(function ($booking) {
                $booking->whereRaw('DATE(COALESCE(final_check_out, check_out)) = ?', [now()->toDateString()])
                    ->where(function ($booking) {
                        if (date('H:i:s') > gs()->checkout_time) {
                            return $booking;
                        } else {
                            return $booking->where('id', '0');
                        }
                    });
            });
        });
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', Status::BOOKING_CANCELED);
    }

    public function scopeTodayCheckIn($query)
    {
        return $query->whereDate('check_in', now());
    }

    public function scopeTodayCheckout($query)
    {
        return $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) = ?', [now()->toDateString()]);
    }

    public function scopeRefundable($query)
    {
        return $query->canceled()->whereRaw('(booking_fare + service_cost + admin_charge + extra_charge + security_deposit - refunded_amount - paid_amount) < 0');
    }

    public function scopeWithDue($query)
    {
        return $query->whereRaw(self::DUE_EXPRESSION . ' > 0');
    }

    public function scopeKeyGiven($query)
    {
        return $query->where('key_status', Status::KEY_GIVEN);
    }

    public function scopeKeyNotGiven($query)
    {
        return $query->where('key_status', Status::KEY_NOT_GIVEN);
    }
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    // 2. MAGIC ACCESSOR: Lets you call $bookedRoom->building_id
    public function getBuildingIdAttribute()
    {
        return $this->room ? $this->room->building_id : null;
    }

    // 3. MAGIC ACCESSOR: Lets you call $bookedRoom->building to get the building model
    public function getBuildingAttribute()
    {
        return $this->room ? $this->room->building : null;
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            function () {
                if (now() >= $this->check_in && $this->status == Status::BOOKING_ACTIVE) {
                    $class = "badge--success";
                    $text = 'Running';
                } elseif (now() < $this->check_in && $this->status == Status::BOOKING_ACTIVE) {
                    $class = "badge--warning";
                    $text = 'Upcoming';
                } elseif ($this->status == Status::BOOKING_CANCELED) {
                    $class = "badge--danger";
                    $text = 'Canceled';
                } else {
                    $class = "badge--dark";
                    $text = 'Checked Out';
                }

                $html = "<small class='badge $class'>" . trans($text) . "</small>";
                return $html;
            }
        );
    }
    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function totalAmount(): Attribute
    {
        return new Attribute(
            function () {
                return getAmount($this->booking_fare + $this->tax_charge + $this->service_cost + $this->extra_charge + $this->cancellation_fee - $this->extra_charge_subtracted);
            }
        );
    }

    public function due()
    {
        return ($this->booking_fare - $this->security_deposit) - $this->paid_amount;
    }

    public function isDelayed()
    {
        $currentDate = date('Y-m-d');
        $currentTime = date('H:i:s');
        $checkout = $this->final_check_out ?: $this->check_out;
        if ($this->status == Status::BOOKING_ACTIVE && ($checkout < $currentDate || ($checkout == $currentDate && $currentTime > gs()->checkout_time))) {
            return 1;
        } else {
            return 0;
        }
    }

    public function extraCharge()
    {
        return $this->extra_charge;
    }
    public function securityDeposit()
    {
        return $this->security_deposit;
    }
    public function adminCharge()
    {
        return $this->admin_charge;
    }
    public function ejari()
    {
        return $this->ejari;
    }

    public function taxPercentage()
    {
        return $this->tax_charge * 100 / ($this->booking_fare > 0 ? $this->booking_fare : 1);
    }

    public function createActionHistory($remark, $details = null)
    {
        $bookingActionHistory             = new BookingActionHistory();
        $bookingActionHistory->booking_id = $this->id;
        $bookingActionHistory->remark     = $remark;
        $bookingActionHistory->details    = $details;
        $bookingActionHistory->admin_id   = authAdmin()->id;
        $bookingActionHistory->save();
    }
    public function actionHistory()
    {
        // Replace 'ActionHistory' with the correct model class name if it differs
        return $this->hasMany(BookingActionHistory::class, 'booking_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function createPaymentLog($amount, $type, $isUser = false)
    {
        $paymentLog             = new PaymentLog();
        $paymentLog->booking_id = $this->id;
        $paymentLog->amount     = $amount;
        $paymentLog->type       = $type;
        $paymentLog->admin_id   = $isUser ? 0 : authAdmin()->id;
        $paymentLog->save();
    }
    public function partition()
    {
        // Adjust 'Partition' to match your actual model namespace if it's different
        return $this->belongsTo(Partition::class, 'partition_id');
    }
    public function building()
    {
        // Adjust 'Partition' to match your actual model namespace if it's different
        return $this->belongsTo(Building::class, 'building_id');
    }
    public function ExtendBooking()
    {
        return $this->hasMany(Extend::class, 'booking_id', 'id');
    }
}
