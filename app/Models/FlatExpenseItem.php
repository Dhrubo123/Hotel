<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlatExpenseItem extends Model
{
    public function master()
    {
        return $this->belongsTo(FlatExpenseTemplateMaster::class, 'master_id');
    }
}
