<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_packaging_id',
        'packaging_name',
        'product_name',
        'product_price',
        'discount_price',
        'quantity',
        'subtotal',
        'weight_grams',
    ];

    protected $casts = [
        'product_price'  => 'decimal:2',
        'discount_price' => 'decimal:2',
        'subtotal'       => 'decimal:2',
    ];

    /**
     * Alias accessor for price to map to product_price
     */
    public function getPriceAttribute()
    {
        return $this->product_price;
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function packaging()
    {
        return $this->belongsTo(ProductPackaging::class, 'product_packaging_id');
    }
}
