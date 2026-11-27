<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    protected $fillable = [
        'floor_number', 'floor_name', 'total_area',
    ];

    public function officeSpaces()
    {
        return $this->hasMany(OfficeSpace::class);
    }
}