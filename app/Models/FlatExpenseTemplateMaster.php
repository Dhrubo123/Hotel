<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlatExpenseTemplateMaster extends Model
{
    public function items()
    {
        return $this->hasMany(FlatExpenseItem::class, 'master_id');
    }
}
