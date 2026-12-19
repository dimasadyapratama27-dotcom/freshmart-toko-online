# FreshMart (Laravel)

Website toko online produk segar (sayur, buah, rempah, dan bahan pangan) berbasis Laravel. dan hasil tani segar dengan 4 peran: **admin, driver, mitra, konsumen**.Dibangun dengan **Laravel** (PHP) dan **MySQL**. Fitur: katalog produk, keranjang, kode promo, checkout, pembayaran (simulasi),pelacakan pesanan, wishlist, alamat, dashboard admin/mitra/driver, laporan, keuangan, dan pengumuman.

> Repo ini berisi kode aplikasi saja (folder `app`, `routes`, `database`, `resources`, `public`, dll.).
> Folder `vendor` dan `.env` dibuat saat instalasi (lihat di bawah).

## Kebutuhan
- PHP 8.2 atau lebih baru, Composer, MySQL/MariaDB (XAMPP sudah cukup)

## Instalasi dari repo ini (setelah clone dari GitHub)
Jika repo ini sudah berisi **proyek Laravel lengkap** (ada `artisan` dan `composer.json`):
```bash
composer install
copy .env.example .env        # Linux/Mac: cp .env.example .env
php artisan key:generate
# buat database kosong "freshmart" di phpMyAdmin
php artisan migrate:fresh --seed
php artisan serve
```
Buka http://localhost:8000

## Membuat proyek dari file zip ini (sekali saja)
Zip ini hanya berisi file aplikasi. Tempelkan ke Laravel baru:
```bash
composer create-project laravel/laravel freshmart
```
Salin **seluruh isi** zip ini ke dalam folder `freshmart`, timpa semua file yang ditanya
(Windows: `xcopy /E /Y /I folder-zip\* freshmart\`, Linux/Mac: `cp -r folder-zip/. freshmart/`). Lalu:
```bash
cd freshmart
copy /Y .env.example .env     # Linux/Mac: cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Sebelum `migrate`, buat database kosong `freshmart` (phpMyAdmin) dan pastikan `DB_*` di `.env` sesuai.

## Akun contoh
| Role | Email | Password |
|---|---|---|
| Admin | admin@freshmart.com | admin12345 |
| Driver | driver@freshmart.com, driver2@freshmart.com | driver123 |
| Mitra | mitra.pertanian@freshmart.com | mitra123 |
| Konsumen | pelanggan1@example.com sampai pelanggan8@example.com | pelanggan123 |

Semua role login lewat satu halaman: `/masuk`.

## Database
13 tabel dibuat lewat migration di `database/migrations`:
`users`, `categories`, `partners`, `products`, `orders`, `order_items`, `wishlists`, `addresses`,
`promos`, `finances`, `announcements`, `activity_logs`, `settings` (+ `sessions`, `password_reset_tokens`).
Data contoh ada di `database/seeders/data.sql` (dijalankan oleh `DatabaseSeeder`).
File `database/kmp.sql` adalah dump MySQL siap-import (phpMyAdmin) untuk keperluan pengumpulan tugas.

## Struktur singkat
- `routes/web.php` : semua route
- `app/Models` : model Eloquent
- `app/Http/Controllers` : controller (toko, akun, dashboard)
- `app/Http/Middleware` : pembatas role dan sesi
- `resources/views` : tampilan Blade
- `config/kmp.php`, `config/shop.php`, `config/dash.php` : pengaturan toko, ongkir/pembayaran, menu dashboard
