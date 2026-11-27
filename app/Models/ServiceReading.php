<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceReading extends Model
{
    protected $fillable = [
        'contract_id', 'billing_month', 'old_electric', 'new_electric', 'old_water', 'new_water', 'parking_count', 'overtime_hours',
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}