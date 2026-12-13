<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use GlobalStatus;
    use HasFactory;
    public function expenses()
    {
        // Assuming your 'expenses' table has a 'expense_category_id' foreign key
        return $this->hasMany(Expense::class, 'expense_category_id');
    }
}
