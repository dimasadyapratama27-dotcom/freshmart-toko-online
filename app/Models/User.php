<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'active' => 'boolean',
        'password' => 'hashed',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    /** Produk favorit (tabel wishlists). */
    public function wishlist(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function isMitra(): bool
    {
        return str_starts_with((string) $this->role, 'mitra_');
    }

    public function isStaff(): bool
    {
        return $this->role !== 'konsumen';
    }

    public function getRoleLabelAttribute(): string
    {
        return config('dash.roles.'.$this->role, (string) $this->role);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('uploads/'.$this->photo) : null;
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(mb_substr((string) $this->name, 0, 1));
    }

    public function hasWished(int $productId): bool
    {
        return $this->wishlist()->where('products.id', $productId)->exists();
    }

    /** Simpan/hapus favorit. Mengembalikan true jika baru disimpan. */
    public function toggleWishlist(int $productId): bool
    {
        $res = $this->wishlist()->toggle($productId);

        return count($res['attached']) > 0;
    }
}
