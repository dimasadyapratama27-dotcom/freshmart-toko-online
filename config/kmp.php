<?php

// Pengaturan khusus aplikasi toko. Ubah sesuai kebutuhan.
// (Pengaturan database, session, dll. ada di file .env)
return [
    'name' => 'FreshMart',
    'tagline' => 'Sayur & Buah Segar',        // tampil di bawah nama aplikasi
    'partner' => 'Sumber Jaya',              // nama mitra
    'timezone' => 'Asia/Jakarta',
    // Alamat akun media sosial untuk ikon di footer (kosongkan jika belum ada). Contoh: "https://instagram.com/namaakun"
    'social' => ['instagram' => '', 'tiktok' => '', 'facebook' => '', 'youtube' => ''],
    'whatsapp' => '6281234567890',           // format internasional tanpa +
    'phone' => '+62 812-3456-7890',
    'email' => 'cs@freshmart.com',
    // Lokasi toko (tampil di landing page, dipakai driver sebagai titik jemput/singgah). Titik diambil dari Google Maps.
    'store' => [
        'name' => 'FreshMart',
        'address' => 'Ruko Ifolia, Jl. Harapan Indah Boulevard No.61 Blk HY, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17132',
        'lat' => -6.1527641,
        'lng' => 106.9859557,
    ],
];
