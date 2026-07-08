<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'midtrans_transaction_id',
        'status',
        'payment_type',
        'gross_amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
