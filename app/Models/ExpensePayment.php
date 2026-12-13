<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpensePayment extends Model
{
    protected $guarded = ['id'];

    public function expenseBill()
    {
        return $this->belongsTo(Expense::class);
    }
    public function expense()
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }
}
