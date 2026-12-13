<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\GlobalStatus;

class Owner extends Model
{
    // use Searchable;
    use GlobalStatus;
    use HasFactory;

    protected $fillable = [
        'owner_name',
        'phone',
        'email',
        'emirates_id',
        'address',
        'photo',
        'status'
    ];
    public function rooms()
    {
        return $this->hasMany(Room::class, 'owner_id');
    }

    public function units()
    {
        return $this->hasMany(UnitOwnership::class);
    }
    public function ownerships()
    {
        return $this->hasMany(UnitOwnership::class);
    }
    public function unitOwnerships()
    {
        return $this->hasMany(UnitOwnership::class);
    }
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }
}
