<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Partner extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Mitra utama (satu-satunya): Sumber Jaya. */
    public static function main(): ?Partner
    {
        static $m = false;
        if ($m === false) {
            $m = static::orderBy('id')->first();
        }

        return $m;
    }

    /** Mitra tunggal memegang semua produk toko. */
    public function products(): Builder
    {
        return Product::query();
    }

    /** Item terjual (pesanan sudah dibayar). Tidak memuat data pembeli. */
    public function soldItems(): Collection
    {
        return OrderItem::with('order')
            ->whereIn('order_id', Order::where('payment_status', 'paid')->select('id'))
            ->get();
    }

    public function sales(): int
    {
        return (int) $this->soldItems()->sum(fn ($i) => $i->price * $i->qty);
    }

    public function balance(): int
    {
        $net = (int) round($this->sales() * (100 - (int) setting('commission', 10)) / 100);

        return $net - (int) Finance::where('partner_id', $this->id)->where('type', 'keluar')->sum('amount');
    }
}
