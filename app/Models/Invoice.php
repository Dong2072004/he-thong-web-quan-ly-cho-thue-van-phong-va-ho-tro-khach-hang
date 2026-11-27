<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_code', 'contract_id', 'billing_month', 'rent_amount', 'service_amount', 'old_debt', 'total_amount', 'payment_status', 'paid_at',
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}