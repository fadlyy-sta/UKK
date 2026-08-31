<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User merepresentasikan tabel 'users' di database.
 * Menyimpan data pengguna aplikasi seperti pelanggan dan admin.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     * Meliputi nama, email, nomor HP, kata sandi, peran (admin/pelanggan), dan foto profil.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
    ];

    /**
     * Kolom yang disembunyikan saat model diubah menjadi array atau JSON.
     * Digunakan untuk mengamankan data sensitif seperti password.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mendefinisikan tipe data untuk kolom tertentu.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Otomatis meng-hash password
        ];
    }

    /**
     * Accessor untuk mendapatkan URL foto profil pengguna.
     * Jika avatar tidak ada, akan mengembalikan gambar avatar bawaan dari UI Avatars.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->avatar) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }
            return asset($this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=16A34A&color=fff';
    }

    /**
     * Mengecek apakah pengguna memiliki peran sebagai admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Relasi HasMany ke model Address.
     * Seorang pengguna bisa memiliki banyak alamat pengiriman.
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Relasi HasOne ke model Address.
     * Mengambil satu alamat utama (is_primary = true) milik pengguna.
     */
    public function primaryAddress()
    {
        return $this->hasOne(Address::class)->where('is_primary', true);
    }

    /**
     * Relasi HasMany ke model Order.
     * Seorang pengguna bisa memiliki banyak pesanan.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relasi HasMany ke model Cart.
     * Seorang pengguna bisa memiliki keranjang belanja.
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Relasi HasMany ke model ActivityLog.
     * Mencatat semua aktivitas yang dilakukan oleh pengguna.
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Relasi HasMany ke model Wishlist.
     * Pengguna bisa memiliki banyak produk di daftar keinginan (wishlist).
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relasi BelongsToMany ke model Product melalui tabel 'wishlists'.
     * Mengambil daftar produk yang ada di wishlist pengguna.
     */
    public function wishlistProducts()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    /**
     * Mengecek apakah sebuah produk ada di dalam wishlist pengguna.
     */
    public function hasInWishlist($productId): bool
    {
        return $this->wishlists()->where('product_id', $productId)->exists();
    }
}
