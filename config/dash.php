<?php
// Menu sidebar (PC) per role dan menu bawah (HP). Format: [label, nama route, ikon]
$mitra = [
    ["Dashboard", "dash.home", "grid"],
    ["Profil Mitra", "dash.partner.profile", "store"],
    ["Produk Saya", "dash.products.index", "box"],
    ["Pesanan", "dash.orders", "receipt"],
    ["Penjualan", "dash.sales", "chart"],
    ["Laporan", "dash.report", "clipboard"],
    ["Pengaturan", "dash.settings", "cog"],
];
$mitraTabs = [["Beranda", "dash.home", "home"], ["Pesanan", "dash.orders", "receipt"], ["Laporan", "dash.report", "clipboard"], ["Profil", "dash.settings", "user"]];
$ops = [["Beranda", "dash.home", "home"], ["Laporan", "dash.report", "clipboard"], ["Notifikasi", "dash.notifications", "bell"], ["Profil", "dash.settings", "user"]];

return [
    "roles" => [
        "admin" => "Admin", "driver" => "Driver",
        "mitra_pertanian" => "Mitra Pertanian",
        "konsumen" => "Konsumen",
    ],
    // role mitra -> slug kategori utama yang dipegangnya
    "mitra_group" => ["mitra_pertanian" => "pertanian"],
    "menus" => [
        "admin" => [
            ["Dashboard", "dash.home", "grid"],
            ["Manajemen Akun & Peran", "dash.users", "users"],
            ["Pengguna", "dash.members", "users"],
            ["Mitra", "dash.partners", "store"],
            ["Kategori", "dash.categories", "tag"],
            ["Produk", "dash.products.index", "box"],
            ["Pesanan", "admin.pesanan.index", "receipt"],
            ["Penugasan Driver", "dash.assign", "truck"],
            ["Pembayaran", "dash.payments", "card"],
            ["Keuangan", "dash.finance", "wallet"],
            ["Promo & Kode Promo", "dash.promos", "percent"],
            ["Pengumuman", "dash.announcements", "megaphone"],
            ["Laporan", "dash.report", "clipboard"],
            ["Log Aktivitas", "dash.activity", "history"],
            ["Pengaturan Sistem", "dash.system", "sliders"],
            ["Pengaturan", "dash.settings", "cog"],
        ],
        "mitra_pertanian" => $mitra,
        "driver" => [
            ["Dashboard", "dash.home", "grid"],
            ["Tugas", "dash.driver.deliveries", "truck"],
            ["Riwayat", "dash.driver.history", "history"],
            ["Pendapatan", "dash.driver.earnings", "wallet"],
            ["Profil Driver", "dash.driver.profile", "car"],
            ["Pengaturan", "dash.settings", "cog"],
        ],
    ],
    "tabs" => [
        "admin" => $ops,
        "mitra_pertanian" => $mitraTabs,
        "driver" => [["Beranda", "dash.home", "home"], ["Tugas", "dash.driver.deliveries", "truck"], ["Riwayat", "dash.driver.history", "history"], ["Profil", "dash.settings", "user"]],
    ],
    "banners" => [
        "mitra_pertanian" => ["Pertanian Maju", "🌾🥬🌶️"],
    ],
];
