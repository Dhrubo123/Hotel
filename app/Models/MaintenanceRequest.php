<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'tenant_id',
        'category_id',
        'title',
        'description',
        'request_date',
        'priority',
        'status'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
    public function category()
    {
        return $this->belongsTo(MaintenanceCategory::class, 'category_id');
    }
}
