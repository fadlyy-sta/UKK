<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model ProductPackaging merepresentasikan tabel 'product_packagings' di database.
 * Menyimpan varian kemasan atau ukuran produk beserta harga spesifiknya.
 */
class ProductPackaging extends Model
{
    use HasFactory;

    /**
     * Menentukan nama tabel secara eksplisit.
     */
    protected $table = 'product_packagings';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'product_id',
        'name',
        'price',
        'multiplier_qty',
        'is_default',
    ];

    /**
     * Mendefinisikan tipe data untuk kolom tertentu.
     */
    protected $casts = [
        'price'          => 'decimal:2',
        'multiplier_qty' => 'integer',
        'is_default'     => 'boolean',
    ];

    /**
     * Relasi BelongsTo ke model Product.
     * Kemasan ini adalah bagian dari satu produk tertentu.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
