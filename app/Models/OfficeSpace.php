<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeSpace extends Model
{
    protected $fillable = [
        'floor_id', 'room_code', 'area', 'base_price', 'status',
    ];

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'space_id');
    }
}