<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenancyContract extends Model
{
    protected $hidden = ['issued_pdf', 'signed_pdf'];

    protected $casts = [
        'details' => 'array',
        'issued_at' => 'datetime',
        'signed_at' => 'datetime',
    ];
}
