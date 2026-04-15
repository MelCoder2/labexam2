<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 
        'amount_paid', 
        'change_given', 
        'payment_method', 
        'payment_status', 
        'paid_at', 
        'remarks'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function processPayment($amount)
    {
        $this->amount_paid = $amount;
        $this->change_given = $amount - $this->order->total_amount;
        $this->payment_status = 'paid';
        $this->paid_at = now();
        $this->save();

        $this->order->status = 'completed';
        $this->order->save();
    }
}