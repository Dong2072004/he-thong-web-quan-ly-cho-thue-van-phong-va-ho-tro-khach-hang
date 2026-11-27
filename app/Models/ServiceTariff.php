<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTariff extends Model
{
    protected $fillable = [
        'service_code', 'service_name', 'unit_price', 'unit', 'is_active',
    ];
}