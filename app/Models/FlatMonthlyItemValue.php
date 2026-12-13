<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlatMonthlyItemValue extends Model
{
    public function flat()
    {
        return $this->belongsTo(Room::class, 'flat_id');
    }
    public function item()
    {
        return $this->belongsTo(FlatExpenseItem::class, 'item_id');
    }
}
