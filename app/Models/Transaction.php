<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'service_id',
        'weight',
        'speed',
        'delivery_type',
        'express_fee',
        'delivery_fee',
        'points_used',
        'points_discount',
        'voucher_code',
        'voucher_discount',
        'total_price',
        'payment_method',
        'payment_status',
        'payment_proof',
        'laundry_status',
        'notes',
        'estimated_finish',
    ];

    protected $casts = [
        'estimated_finish' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
