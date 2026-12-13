<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use GlobalStatus;
    use HasFactory;
    protected $fillable = [
        'title',
        'file',
        'status',
    ];
}
