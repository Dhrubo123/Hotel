<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\GlobalStatus;

class Bank extends Model
{
    use SoftDeletes, GlobalStatus;

    protected $fillable = [
        'name',
        'account_name',
        'account_number',
        'branch',
        'balance',
        'status',
    ];
}
