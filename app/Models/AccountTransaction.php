<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountTransaction extends Model
{
    protected $fillable = [
        'payment_method',
        'expense_id',
        'account_id',
        'room_id',
        'agent_id',
        'employee_id',
        'booking_id',
        'tenant_id',
        'investment_id',
        'landlord_id',
        'room_cost_id',
        'created_by',
        'trxn_id',
        'cheque_number',
        'given_date',
        'clearing_date',
        'transaction_date',
        'debit',
        'credit',
        'head_type',
        'note',
        'month',
        'year',
        'status',
    ];
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'landlord_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'account_id');
    }
}
