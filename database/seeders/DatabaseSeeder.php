<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /** Password akun contoh per role (lihat README). */
    private const PASSWORDS = [
        'admin' => 'admin12345',
        'driver' => 'driver123',
        'mitra_pertanian' => 'mitra123',
        'konsumen' => 'pelanggan123',
    ];

    public function run(): void
    {
        // Data contoh: user, kategori, mitra, produk, pesanan, promo, keuangan, dll.
        Schema::disableForeignKeyConstraints();
        DB::unprepared(file_get_contents(database_path('seeders/data.sql')));
        Schema::enableForeignKeyConstraints();

        // Password di-hash dengan bcrypt Laravel.
        foreach (DB::table('users')->get(['id', 'role']) as $u) {
            DB::table('users')->where('id', $u->id)->update([
                'password' => Hash::make(self::PASSWORDS[$u->role] ?? 'password123'),
            ]);
        }

        DB::table('orders')->whereNull('driver_id')->whereNotNull('pickup_driver_id')
            ->update(['driver_id' => DB::raw('pickup_driver_id')]);
        DB::statement('UPDATE orders SET ready_at = COALESCE(pickup_at, shipped_at, delivered_at) WHERE pickup_at IS NOT NULL OR shipped_at IS NOT NULL OR delivered_at IS NOT NULL');
        DB::table('orders')->where('status', 'menunggu')->where('payment_status', 'unpaid')->where('payment', '<>', 'cod')
            ->update(['expires_at' => now()->addHours(24)]);
    }
}
