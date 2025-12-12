<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'total_amount',
        'payment_status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payload',
    ];

    protected $casts = [
        'midtrans_payload' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
