<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model OrderItem merepresentasikan tabel 'order_items' di database.
 * Menyimpan detail setiap produk yang dibeli dalam sebuah pesanan.
 */
class OrderItem extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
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

    /**
     * Mendefinisikan tipe data untuk harga dan subtotal.
     */
    protected $casts = [
        'product_price'  => 'decimal:2',
        'discount_price' => 'decimal:2',
        'subtotal'       => 'decimal:2',
    ];

    /**
     * Accessor alias untuk mendapatkan nilai dari product_price.
     */
    public function getPriceAttribute()
    {
        return $this->product_price;
    }

    /**
     * Relasi BelongsTo ke model Order.
     * Item ini merupakan bagian dari satu pesanan.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi BelongsTo ke model Product.
     * Item ini merujuk ke data produk asli.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi BelongsTo ke model ProductPackaging.
     * Menyimpan informasi kemasan dari produk yang dipesan.
     */
    public function packaging()
    {
        return $this->belongsTo(ProductPackaging::class, 'product_packaging_id');
    }
}
