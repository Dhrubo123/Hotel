<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use GlobalStatus;
    use HasFactory;

    protected $guarded = ['id'];
    public function rooms()
    {
        return $this->hasMany(Room::class, 'agent_id');
    }
    // app/Models/Agent.php

    public function commission()
    {
        // Assuming a RentPayment belongs to an Agent via agent_id
        return $this->hasMany(Room::class, 'agent_id');
    }

    public function agentPayments()
    {
        // This tracks the actual payments MADE to the agent
        return $this->hasMany(AgentPayment::class, 'agent_id');
    }
}
