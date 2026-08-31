<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Category merepresentasikan tabel 'categories' di database.
 * Menyimpan data kategori yang mengelompokkan produk.
 */
class Category extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'image',
        'description',
    ];

    /**
     * Relasi HasMany ke model Product.
     * Sebuah kategori bisa memiliki banyak produk.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
