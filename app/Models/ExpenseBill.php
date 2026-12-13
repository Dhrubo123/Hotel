<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseBill extends Model
{
    protected $guarded = ['id'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function vendor()
    {
        // Assuming your supplier/vendor model is named 'Vendor' or 'Supplier'
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
