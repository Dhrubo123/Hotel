<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePayment extends Model
{
    protected $fillable = ['employee_id', 'created_by', 'date', 'month', 'year', 'amount', 'extra_pay', 'cut', 'paid_amount', 'note'];
}
