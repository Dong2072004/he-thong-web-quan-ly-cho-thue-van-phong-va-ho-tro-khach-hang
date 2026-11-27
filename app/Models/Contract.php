<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'contract_code', 'tenant_id', 'space_id', 'start_date', 'end_date', 'rental_price', 'deposit_amount', 'status',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function space()
    {
        return $this->belongsTo(OfficeSpace::class, 'space_id');
    }

    public function serviceReadings()
    {
        return $this->hasMany(ServiceReading::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}