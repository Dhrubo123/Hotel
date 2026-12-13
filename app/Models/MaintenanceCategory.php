<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\GlobalStatus;

class MaintenanceCategory extends Model
{
    use HasFactory;
    use GlobalStatus;
    protected $guarded = ['id'];
}
