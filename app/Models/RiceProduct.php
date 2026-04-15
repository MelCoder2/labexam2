<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'price_per_kg', 
        'stock_quantity', 
        'description'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function updateStock($quantity)
    {
        $this->stock_quantity -= $quantity;
        $this->save();
    }
}