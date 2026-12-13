<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use GlobalStatus;
    use HasFactory;
    protected $table = 'expenses';

    protected $fillable = [
        'expense_category_id',
        'amount',
        'booking_amount',
        'expense_date',
        'details',
        'payment_method',
        'bank_account_id',
        'cheque_number',
        'given_date',
        'attachment',
    ];
    public function category()
    {
        // Ensure 'expense_category_id' matches your migration column name
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }


    public function payments()
    {
        return $this->hasMany(ExpensePayment::class, 'expense_id');
    }
}
