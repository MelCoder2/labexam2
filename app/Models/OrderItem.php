<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 
        'rice_product_id', 
        'quantity_kg', 
        'price_per_kg', 
        'subtotal'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function riceProduct()
    {
        return $this->belongsTo(RiceProduct::class);
    }
}