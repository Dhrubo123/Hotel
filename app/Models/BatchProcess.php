<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchProcess extends Model
{
    protected $guarded = ['id'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
