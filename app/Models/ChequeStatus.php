<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChequeStatus extends Model
{
    protected $fillable = [
        'cheque_id',
        'date',
        'status'
    ];
}
