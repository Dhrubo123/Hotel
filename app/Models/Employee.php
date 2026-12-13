<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use GlobalStatus;
    use HasFactory;
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function salary()
    {
        return $this->hasOne(Salary::class, 'employee_id');
    }
    public function monthlyPayments()
    {
        return $this->hasMany(EmployeePayment::class, 'employee_id');
    }
}
