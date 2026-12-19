<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Semua produk dijual oleh satu mitra (Sumber Jaya). */
    public function getPartnerAttribute(): ?Partner
    {
        return Partner::main();
    }

    public function getRupiahAttribute(): string
    {
        return number_format((int) $this->price, 0, ',', '.');
    }

    /** Persen diskon untuk bagian produk ini (lihat config/shop.php > card). */
    public function getDiscountPctAttribute(): int
    {
        return (int) config('shop.card.discount.'.($this->section ?? ''), 0);
    }

    /** Harga coret (sebelum diskon), dibulatkan ke atas per Rp500. Null bila tanpa diskon. */
    public function getOldPriceAttribute(): ?int
    {
        $d = $this->discount_pct;
        if ($d <= 0 || $d >= 90) {
            return null;
        }

        return (int) (ceil(((int) $this->price) / (1 - $d / 100) / 500) * 500);
    }

    public function getOldRupiahAttribute(): ?string
    {
        $old = $this->old_price;

        return $old ? number_format($old, 0, ',', '.') : null;
    }

    /** Persen hemat dari harga coret vs harga sekarang. 0 bila tanpa diskon. */
    public function getSavePctAttribute(): int
    {
        $old = $this->old_price;

        return $old && $old > (int) $this->price ? (int) round(($old - (int) $this->price) / $old * 100) : 0;
    }

    /** Badge kartu: [[teks, warna], ...]. */
    public function getBadgesAttribute(): array
    {
        $out = (array) config('shop.card.badges.'.($this->section ?? ''), []);
        $stock = (int) ($this->stock ?? 0);
        if ($stock <= 0) {
            return [['Habis', 'grey']];
        }
        $pct = $this->save_pct;
        foreach ($out as $i => $b) {
            if ($pct > 0 && preg_match('/^(Hemat|Diskon)/i', (string) $b[0])) {
                $out[$i][0] = 'Hemat '.$pct.'%';
            }
        }
        if ($stock <= (int) config('shop.card.low_stock', 5)) {
            if (count($out) >= 2) {
                array_pop($out);
            }
            $out[] = ['Sisa '.$stock.' '.($this->unit ?? ''), 'orange'];
        }

        return array_slice($out, 0, 2);
    }

    /** Jumlah produk ini yang sudah ada di keranjang (session). */
    public function getInCartAttribute(): int
    {
        return (int) (session('cart', [])[$this->id] ?? 0);
    }

    /** Foto upload; jika tidak ada, pakai public/images/products/{nama-produk}.jpg|png|webp */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('uploads/'.$this->image);
        }

        return site_img('products/'.Str::slug((string) $this->name));
    }
}
