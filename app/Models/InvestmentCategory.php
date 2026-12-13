<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status'
    ];
    public function investments()
    {
        return $this->hasMany(Investment::class, 'investment_category_id');
    }
}
