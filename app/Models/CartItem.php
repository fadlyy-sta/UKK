<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model CartItem merepresentasikan tabel 'cart_items' di database.
 * Menyimpan rincian setiap produk dan kuantitasnya di dalam keranjang belanja.
 */
class CartItem extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'cart_id',
        'product_id',
        'product_packaging_id',
        'packaging_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * Relasi BelongsTo ke model Cart.
     * Item ini merupakan bagian dari satu keranjang belanja.
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Relasi BelongsTo ke model Product.
     * Item ini mengacu pada satu produk tertentu.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi BelongsTo ke model ProductPackaging.
     * Menghubungkan item ini dengan jenis kemasan produk yang dipilih.
     */
    public function packaging()
    {
        return $this->belongsTo(ProductPackaging::class, 'product_packaging_id');
    }
}
