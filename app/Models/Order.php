<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
        'processed_at' => 'datetime',
        'ready_at' => 'datetime',
        'pickup_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return config('shop.statuses.'.$this->status, (string) $this->status);
    }

    public function getPaymentLabelAttribute(): string
    {
        return config('shop.payments.'.$this->payment.'.label', (string) $this->payment);
    }

    public function getShippingLabelAttribute(): string
    {
        return config('shop.shipping.'.$this->shipping_method.'.label', (string) $this->shipping_method);
    }

    /** Pesanan Dibuat > Pembayaran Berhasil > Diproses > Dikirim > Sampai */
    public function timeline(): array
    {
        $days = (int) config('shop.shipping.'.$this->shipping_method.'.days', 3);
        $eta = $this->created_at->copy()->addDays($days);
        $steps = [
            ['Pesanan Dibuat', $this->created_at],
            ['Pembayaran Berhasil', $this->paid_at],
            ['Diproses', $this->processed_at],
            ['Dikirim', $this->shipped_at],
            ['Sampai', $this->delivered_at],
        ];
        $out = [];
        foreach ($steps as $i => $s) {
            $out[] = [
                'label' => $s[0],
                'done' => (bool) $s[1],
                'text' => $s[1] ? $s[1]->format('d M Y, H:i') : ($i === 4 ? 'Estimasi '.$eta->format('d M Y') : ''),
            ];
        }

        return $out;
    }

    /** Batas waktu bayar dihitung dari sekarang. */
    public static function deadlineFromNow(): Carbon
    {
        return now()->addHours((int) config('shop.payment_deadline_hours', 24));
    }

    /** Barang sudah siap dijemput (ditandai mitra) atau sudah dijemput. */
    public function isReady(): bool
    {
        return (bool) ($this->ready_at ?: $this->pickup_at);
    }

    /** Batalkan pesanan non-COD yang lewat batas bayar, kembalikan stok. Mengembalikan jumlah yang dibatalkan. */
    public static function expireOverdue(): int
    {
        $n = 0;
        $rows = static::query()
            ->where('status', 'menunggu')
            ->where('payment_status', 'unpaid')
            ->where('payment', '<>', 'cod')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();
        foreach ($rows as $o) {
            $o->cancel();
            $o->update(['payment_status' => 'failed']);
            log_activity('Pesanan #'.$o->code.' dibatalkan otomatis: batas waktu pembayaran habis');
            $n++;
        }

        return $n;
    }

    /** Tandai lunas; pesanan yang menunggu otomatis masuk proses. */
    public function markPaid(): void
    {
        $d = ['payment_status' => 'paid', 'paid_at' => $this->paid_at ?? now(), 'expires_at' => null];
        if ($this->status === 'menunggu') {
            $d += ['status' => 'diproses', 'processed_at' => $this->processed_at ?? now()];
        }
        $this->update($d);
    }

    /** Batalkan pesanan dan kembalikan stok (hanya sekali, aman dipanggil berulang). */
    public function cancel(): void
    {
        if ($this->status === 'dibatalkan') {
            return;
        }
        $this->update(['status' => 'dibatalkan']);
        foreach ($this->items as $it) {
            if ($it->product_id) {
                Product::where('id', $it->product_id)->increment('stock', (int) $it->qty);
            }
        }
    }

    /** Buka kembali pesanan yang dibatalkan karena pembayaran gagal, bila stok masih cukup. */
    public function reopen(): bool
    {
        if ($this->status !== 'dibatalkan') {
            return true;
        }
        if ($this->payment_status !== 'failed') {
            return false;
        }
        foreach ($this->items as $it) {
            $p = $it->product_id ? Product::find($it->product_id) : null;
            if (! $p || $p->stock < $it->qty) {
                return false;
            }
        }
        foreach ($this->items as $it) {
            Product::where('id', $it->product_id)->decrement('stock', (int) $it->qty);
        }
        $this->update(['status' => 'menunggu', 'expires_at' => self::deadlineFromNow()]);

        return true;
    }

    /** Izinkan sesi ini melihat pesanan (setelah checkout / lacak pesanan). */
    public static function grant(string $code): void
    {
        session(['my_orders' => array_values(array_unique(array_merge(session('my_orders', []), [$code])))]);
    }

    /** Pesanan yang boleh dilihat: pemiliknya, admin, atau yang baru dibuat/dilacak di sesi ini. */
    public static function accessible(string $code): ?Order
    {
        $o = static::where('code', $code)->first();
        $u = auth()->user();
        $ok = $o && (in_array($code, session('my_orders', []), true) || ($u && ($u->id === $o->user_id || $u->role === 'admin')));

        return $ok ? $o : null;
    }
}
