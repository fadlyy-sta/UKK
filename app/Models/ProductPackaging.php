<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPackaging extends Model
{
    use HasFactory;

    protected $table = 'product_packagings';

    protected $fillable = [
        'product_id',
        'name',
        'price',
        'multiplier_qty',
        'is_default',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'multiplier_qty' => 'integer',
        'is_default'     => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
