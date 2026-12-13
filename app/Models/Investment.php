<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'investment_category_id',
        'is_apartment',
        'building_id',
        'room_id',
        'payment_method',
        'bank_account_id',
        'amount',
        'investment_date',
        'details'
    ];
    public function category()
    {
        return $this->belongsTo(InvestmentCategory::class, 'investment_category_id');
    }
}
