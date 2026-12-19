<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\AppBoot;
use App\Http\Middleware\CustomerAuth;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureStaff;
use App\Http\Middleware\GuestOnly;
use Illuminate\Support\Facades\Route;

Route::middleware([AppBoot::class])->group(function () {

    // ===== Toko (publik) =====
    Route::get('/', [ShopController::class, 'home'])->name('home');
    Route::get('/selamat-datang', [ShopController::class, 'intro'])->name('intro');
    Route::get('/mulai', [ShopController::class, 'start'])->name('start');
    Route::get('/kategori', [ShopController::class, 'categories'])->name('categories');
    Route::get('/promo', [ShopController::class, 'promo'])->name('promo');
    Route::get('/produk', [ShopController::class, 'index'])->name('shop');
    Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('product');
    Route::get('/halaman/{slug}', [PageController::class, 'show'])->name('page');

    // ===== Keranjang & checkout =====
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
    Route::post('/kode-promo', [CartController::class, 'applyPromo'])->name('cart.promo');
    Route::delete('/kode-promo', [CartController::class, 'removePromo'])->name('cart.promo.remove');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout')->middleware(CustomerAuth::class);
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware(CustomerAuth::class);
    Route::get('/pesanan/{code}', [CheckoutController::class, 'order'])->name('order.show');
    Route::get('/pesanan/{code}/lacak', [CheckoutController::class, 'progress'])->name('order.progress');
    Route::get('/pembayaran/{code}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{code}/simulasi', [PaymentController::class, 'simulate'])->name('payment.simulate');
    Route::post('/pembayaran/{code}/ulang', [PaymentController::class, 'retry'])->name('payment.retry');
    Route::get('/pembayaran/{code}/metode', [PaymentController::class, 'method'])->name('payment.method');
    Route::post('/pembayaran/{code}/metode', [PaymentController::class, 'changeMethod'])->name('payment.method.update');
    Route::get('/track-order', [CheckoutController::class, 'trackForm'])->name('track');
    Route::post('/track-order', [CheckoutController::class, 'trackFind'])->name('track.find');

    // ===== Login / daftar =====
    Route::middleware(GuestOnly::class)->group(function () {
        Route::get('/login', [AuthController::class, 'show'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
        Route::post('/masuk', [CustomerAuthController::class, 'login']);
        Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
        Route::post('/daftar', [CustomerAuthController::class, 'register']);
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    // ===== Akun konsumen =====
    Route::prefix('akun')->name('account.')->middleware('auth')->group(function () {
        Route::get('/menu', [AccountController::class, 'menu'])->name('menu');
        Route::get('/', [AccountController::class, 'orders'])->name('orders');
        Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
        Route::get('/metode-pembayaran', [AccountController::class, 'payments'])->name('payments');
        Route::post('/wishlist/{product}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
        Route::get('/alamat', [AccountController::class, 'addresses'])->name('addresses');
        Route::post('/alamat', [AccountController::class, 'storeAddress'])->name('addresses.store');
        Route::delete('/alamat/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');
        Route::get('/pengaturan', [AccountController::class, 'settings'])->name('settings');
        Route::put('/pengaturan', [AccountController::class, 'updateSettings'])->name('settings.update');
    });

    // ===== Dasbor staf: admin, driver, mitra (login lewat /login atau /masuk) =====
    Route::prefix('dashboard')->name('dash.')->middleware(['auth', EnsureStaff::class])->group(function () {
        Route::get('/', [DashController::class, 'home'])->name('home');
        Route::get('/notifikasi', [DashController::class, 'notifications'])->name('notifications');

        // Pengaturan akun: semua role
        Route::get('/pengaturan', [SettingsController::class, 'edit'])->name('settings');
        Route::put('/pengaturan/profil', [SettingsController::class, 'profile'])->name('settings.profile');
        Route::post('/pengaturan/foto', [SettingsController::class, 'photo'])->name('settings.photo');
        Route::delete('/pengaturan/foto', [SettingsController::class, 'deletePhoto'])->name('settings.photo.delete');
        Route::put('/pengaturan/password', [SettingsController::class, 'password'])->name('settings.password');

        Route::get('/laporan', [ReportController::class, 'index'])->name('report')->middleware(EnsureRole::class.':admin,mitra');
        Route::get('/mitra', [PartnerController::class, 'index'])->name('partners')->middleware(EnsureRole::class.':admin');

        // --- Admin ---
        Route::middleware(EnsureRole::class.':admin')->group(function () {
            Route::get('/akun', [AdminController::class, 'users'])->name('users');
            Route::post('/akun', [AdminController::class, 'storeUser'])->name('users.store');
            Route::put('/akun/{user}', [AdminController::class, 'updateUser'])->name('users.update');
            Route::patch('/akun/{user}/status', [AdminController::class, 'toggleUser'])->name('users.toggle');
            Route::patch('/mitra/{partner}', [PartnerController::class, 'toggle'])->name('partners.toggle');
            Route::get('/kategori', [AdminController::class, 'categories'])->name('categories');
            Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
            Route::post('/kategori/{category}/gambar', [AdminController::class, 'updateCategoryImage'])->name('categories.image');
            Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
            Route::get('/pembayaran', [AdminController::class, 'payments'])->name('payments');
            Route::patch('/pembayaran/{order}', [AdminController::class, 'markPaid'])->name('payments.paid');
            Route::get('/promo', [AdminController::class, 'promos'])->name('promos');
            Route::post('/promo', [AdminController::class, 'storePromo'])->name('promos.store');
            Route::patch('/promo/{promo}', [AdminController::class, 'togglePromo'])->name('promos.toggle');
            Route::delete('/promo/{promo}', [AdminController::class, 'destroyPromo'])->name('promos.destroy');
            Route::get('/log', [ReportController::class, 'activity'])->name('activity');
            Route::get('/sistem', [AdminController::class, 'system'])->name('system');
            Route::put('/sistem', [AdminController::class, 'updateSystem'])->name('system.update');
            Route::get('/penugasan', [DispatchController::class, 'index'])->name('assign');
            Route::patch('/penugasan/{order}', [DispatchController::class, 'update'])->name('assign.update');
            Route::get('/anggota', [ManagementController::class, 'members'])->name('members');
            Route::get('/keuangan', [ManagementController::class, 'finance'])->name('finance');
            Route::post('/keuangan/pengeluaran', [ManagementController::class, 'storeExpense'])->name('finance.expense');
            Route::post('/keuangan/mitra', [ManagementController::class, 'payPartner'])->name('finance.payout');
            Route::get('/pengumuman', [ManagementController::class, 'announcements'])->name('announcements');
            Route::post('/pengumuman', [ManagementController::class, 'storeAnnouncement'])->name('announcements.store');
            Route::delete('/pengumuman/{announcement}', [ManagementController::class, 'destroyAnnouncement'])->name('announcements.destroy');
        });

        // --- Admin + Mitra: produk ---
        Route::middleware(EnsureRole::class.':admin,mitra')->group(function () {
            Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
            Route::get('/produk/create', [ProductController::class, 'create'])->name('products.create');
            Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
            Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
            Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
            Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        });

        // --- Mitra ---
        Route::middleware(EnsureRole::class.':mitra')->group(function () {
            Route::get('/profil-mitra', [MitraController::class, 'profile'])->name('partner.profile');
            Route::put('/profil-mitra', [MitraController::class, 'updateProfile'])->name('partner.profile.update');
            Route::get('/pesanan-mitra', [MitraController::class, 'orders'])->name('orders');
            Route::patch('/pesanan-mitra/{order}/siap', [MitraController::class, 'ready'])->name('orders.ready');
            Route::get('/penjualan', [MitraController::class, 'sales'])->name('sales');
        });

        // --- Driver ---
        Route::prefix('driver')->name('driver.')->middleware(EnsureRole::class.':driver')->group(function () {
            Route::get('/tugas', [DriverController::class, 'deliveries'])->name('deliveries');
            Route::patch('/tugas/{order}/ambil', [DriverController::class, 'claim'])->name('claim');
            Route::patch('/tugas/{order}/jemput', [DriverController::class, 'donePickup'])->name('pickups.done');
            Route::patch('/pengantaran/{order}/mulai', [DriverController::class, 'start'])->name('start');
            Route::patch('/pengantaran/{order}/selesai', [DriverController::class, 'finish'])->name('finish');
            Route::get('/riwayat', [DriverController::class, 'history'])->name('history');
            Route::get('/pendapatan', [DriverController::class, 'earnings'])->name('earnings');
            Route::get('/profil', [DriverController::class, 'profile'])->name('profile');
            Route::put('/profil', [DriverController::class, 'updateProfile'])->name('profile.update');
        });
    });

    // ===== Pesanan (admin) =====
    Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureRole::class.':admin'])->group(function () {
        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{order}', [AdminOrderController::class, 'update'])->name('pesanan.update');
    });
});
