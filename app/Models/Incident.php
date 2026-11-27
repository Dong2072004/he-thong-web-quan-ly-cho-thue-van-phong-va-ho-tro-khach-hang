<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'incident_code', 'tenant_id', 'title', 'category', 'description', 'image_path', 'technician_name', 'status', 'rating', 'feedback',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}