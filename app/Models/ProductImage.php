<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model ProductImage merepresentasikan tabel 'product_images' di database.
 * Menyimpan galeri gambar untuk setiap produk.
 */
class ProductImage extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'product_id',
        'image_path',
        'is_primary',
    ];

    /**
     * Mendefinisikan tipe data untuk kolom is_primary.
     */
    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * Relasi BelongsTo ke model Product.
     * Gambar ini adalah milik satu produk tertentu.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
