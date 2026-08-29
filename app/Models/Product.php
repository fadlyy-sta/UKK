<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'discount_percent',
        'discount_price',
        'stock',
        'weight_grams',
        'description',
        'is_featured',
        'is_promo',
        'status',
        'expired_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_promo' => 'boolean',
        'expired_at' => 'date',
    ];

    public function getEffectivePriceAttribute()
    {
        if ($this->discount_percent > 0 && $this->discount_price > 0) {
            return $this->discount_price;
        }
        return $this->price;
    }

    /**
     * Check if product is expired relative to current date
     */
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expired_at) {
            return false;
        }
        return Carbon::today()->gt($this->expired_at);
    }

    /**
     * Check if product can be purchased by user
     */
    public function getIsPurchasableAttribute(): bool
    {
        if ($this->status !== 'active') return false;
        if ($this->stock <= 0) return false;
        if ($this->is_expired) return false;
        return true;
    }

    /**
     * Expiry calculation helper: returns days left until expired_at
     * Negative value means already expired
     */
    public function getDaysUntilExpiredAttribute()
    {
        if (!$this->expired_at) {
            return null;
        }
        $today = Carbon::today();
        return (int) $today->diffInDays($this->expired_at, false);
    }

    /**
     * Expiry badge HTML generator for UI
     */
    public function getExpiryBadgeAttribute(): string
    {
        if ($this->is_expired) {
            return '<span class="badge bg-danger text-white px-3 py-1 rounded-pill shadow-sm"><i class="fas fa-times-circle me-1"></i> KEDALUWARSA</span>';
        }

        $days = $this->days_until_expired;
        if ($days === null) {
            return '<span class="badge bg-secondary text-white px-3 py-1 rounded-pill"><i class="fas fa-calendar-check me-1"></i> AMAN</span>';
        }

        if ($days <= 7) {
            return '<span class="badge bg-danger text-white px-3 py-1 rounded-pill shadow-sm"><i class="fas fa-exclamation-triangle me-1"></i> EXPIRED DALAM ' . $days . ' HARI</span>';
        }

        if ($days <= 30) {
            return '<span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fas fa-clock me-1"></i> EXPIRED ' . $days . ' HARI LAGI</span>';
        }

        return '<span class="badge bg-success text-white px-3 py-1 rounded-pill"><i class="fas fa-check-circle me-1"></i> MASIH SEGAR</span>';
    }

    /**
     * Matrix Category calculation based on stock and sales
     */
    public function getSalesMatrixCategoryAttribute($qtySold = 0): string
    {
        if ($this->is_expired || $this->stock <= 0) {
            return 'STOK KRITIS';
        }
        if ($qtySold >= 10 && $this->stock < 20) {
            return 'PERLU PERHATIAN';
        }
        if ($qtySold >= 20) {
            return 'PRODUK POPULER';
        }
        return 'KURANG LAKU';
    }

    /**
     * Matrix Badge HTML generator
     */
    public function getSalesMatrixBadgeAttribute($qtySold = 0): string
    {
        $matrix = $this->getSalesMatrixCategoryAttribute($qtySold);
        switch ($matrix) {
            case 'PERLU PERHATIAN':
                return '<span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fas fa-exclamation-circle me-1"></i> PERLU PERHATIAN</span>';
            case 'STOK KRITIS':
                return '<span class="badge bg-danger text-white px-3 py-1 rounded-pill"><i class="fas fa-ambulance me-1"></i> STOK KRITIS</span>';
            case 'PRODUK POPULER':
                return '<span class="badge bg-success text-white px-3 py-1 rounded-pill"><i class="fas fa-fire me-1"></i> PRODUK POPULER</span>';
            default:
                return '<span class="badge bg-secondary text-white px-3 py-1 rounded-pill"><i class="fas fa-boxes me-1"></i> KURANG LAKU</span>';
        }
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function packagings()
    {
        return $this->hasMany(ProductPackaging::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
