<?php

// Konten teks halaman depan. Ubah di sini tanpa menyentuh view.
return [
    'sections' => [
        'deals' => 'Penawaran Terbaik Untukmu',
        'featured' => 'Produk Pilihan',
        'limited' => 'Produk Terbatas',
        'segar' => 'Panen Segar Hari Ini',
        'monthly' => 'Promo Belanja Bulanan',
    ],
    // Tampilan kartu produk: label (badge) dan diskon per bagian. Ubah di sini tanpa menyentuh view.
    // Warna badge: red, green, orange, pink. 'discount' = persen harga coret yang ditampilkan (0 = tanpa harga coret).
    'card' => [
        'badges' => [
            'deals' => [['Diskon 20%', 'red']],
            'featured' => [['Terlaris', 'pink']],
            'limited' => [['Terbatas', 'orange']],
            'segar' => [['Baru', 'green']],
            'monthly' => [['Hemat', 'red'], ['Bulanan', 'green']],
        ],
        'discount' => ['deals' => 20, 'segar' => 0, 'monthly' => 15],
        'low_stock' => 5,
    ],
    'hero' => [
        ['kicker' => 'Fresh & Healthy', 'title' => "Belanja Bahan\nSegar Setiap Hari", 'text' => "Dari petani mitra Sumber Jaya\nlangsung ke meja Anda", 'emoji' => '🥬🍅🥕🌽🍊', 'link' => '/produk'],
        ['kicker' => 'Buah Segar', 'title' => "Buah Manis\nPanen Hari Ini", 'text' => "Mangga, pisang, jeruk, dan semangka pilihan\ndikirim dalam kondisi segar", 'emoji' => '🍊🥭🍌🍉🍍', 'link' => '/produk?kategori=buah-buahan'],
        ['kicker' => 'Bahan Pangan', 'title' => "Beras & Kacang\nLangsung dari Petani", 'text' => "Beras, jagung, kedelai, dan kacang-kacangan\nhasil panen petani mitra", 'emoji' => '🍚🌽🫘🥜🍠', 'link' => '/produk?kategori=bahan-pangan'],
    ],
    'testimonials' => [
        ['name' => 'Siti Nurhaliza', 'role' => 'Ibu Rumah Tangga', 'text' => 'Belanjanya mudah banget! Sayurnya segar dan pengirimannya juga cepat.', 'rating' => 5, 'emoji' => '👩'],
        ['name' => 'Andi Pratama', 'role' => 'Pelajar', 'text' => 'Kualitas produknya terbaik! Harga juga terjangkau. Sangat puas berbelanja di sini.', 'rating' => 5, 'emoji' => '👨'],
        ['name' => 'Dewi Lestari', 'role' => 'Karyawan Swasta', 'text' => 'Pelayanan sangat ramah dan responnya cepat. Produk selalu fresh!', 'rating' => 5, 'emoji' => '👩'],
        ['name' => 'Rina Wulandari', 'role' => 'Wiraswasta', 'text' => 'Belanja di sini jadi lebih praktis. Sayurnya berkualitas dan harganya bersahabat.', 'rating' => 5, 'emoji' => '👩'],
    ],
    'faqs' => [
        ['q' => 'Bagaimana cara memesan?', 'a' => 'Pilih produk, tekan tombol keranjang, buka halaman Keranjang, lalu lanjut ke pembayaran. Tim kami akan mengonfirmasi total dan jadwal pengiriman.'],
        ['q' => 'Apakah bisa COD?', 'a' => 'Bisa. Pembayaran di tempat (COD) tersedia untuk area pengiriman tertentu. Konfirmasikan area Anda saat memesan.'],
        ['q' => 'Berapa lama pengiriman?', 'a' => 'Pesanan sebelum pukul 14.00 dikirim di hari yang sama. Pesanan setelahnya dikirim keesokan harinya.'],
        ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Transfer bank, QRIS, e-wallet, kartu, dan COD.'],
        ['q' => 'Bagaimana cara mengajukan pengembalian?', 'a' => 'Hubungi kami maksimal 24 jam setelah barang diterima dengan menyertakan foto produk. Kami akan menggantinya jika produk tidak sesuai.'],
    ],
    'shipping' => [
        'reguler' => ['label' => 'Reguler (2-3 hari)', 'eta' => '2-3 hari', 'days' => 3, 'price' => 8000],
        'express' => ['label' => 'Express (1 hari)', 'eta' => '1 hari', 'days' => 1, 'price' => 15000],
    ],
    'payments' => [
        'transfer' => ['label' => 'Transfer Bank', 'desc' => 'BCA, BRI, BNI, Mandiri, dll', 'icon' => '🏦', 'img' => 'images/pay/bank.png', 'bg' => '#e3ecff'],
        'qris' => ['label' => 'QRIS', 'desc' => 'Scan dengan GoPay, OVO, DANA, BCA, Mandiri, BRI, dll', 'icon' => '📱', 'img' => 'images/pay/qris.png', 'bg' => '#fde8e8'],
        'ewallet' => ['label' => 'E-wallet', 'desc' => 'OVO, GoPay, DANA, ShopeePay, dll', 'icon' => '👛', 'img' => 'images/pay/gopay.png', 'bg' => '#dbeafe'],
        'card' => ['label' => 'Kartu Kredit / Debit', 'desc' => 'Visa, Mastercard, JCB', 'icon' => '💳', 'img' => 'images/pay/visa.png', 'bg' => '#d6efe3'],
        'cod' => ['label' => 'COD (Bayar di Tempat)', 'desc' => 'Bayar saat barang diterima', 'icon' => '💵', 'img' => 'images/pay/cod.png', 'bg' => '#dcefd9'],
    ],
    'payment_status' => ['unpaid' => 'Belum Dibayar', 'paid' => 'Sudah Dibayar', 'failed' => 'Gagal'],
    'statuses' => [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ],
    // QRIS toko (foto QR dari GoPay Merchant). Ganti file images/pay/qris-merchant.jpg untuk mengubahnya.
    'qris' => [
        'name' => 'TOKO SAYUR SUMBER JAYA',
        'image' => 'images/pay/qris-merchant.jpg', // cadangan bila QR dinamis gagal tampil
        // Teks QRIS statis toko (hasil baca QR). Nominal pesanan disisipkan otomatis. Kosongkan untuk memakai foto statis saja.
        'payload' => '00020101021126610014COM.GO-JEK.WWW01189360091430203211150210G0203211150303UMI51440014ID.CO.QRIS.WWW0215ID10254374217340303UMI5204581253033605802ID5922TOKO SAYUR SUMBER JAYA6006BEKASI61051721462070703A01630499BB',
    ],
    'bank_accounts' => [
        ['BCA', '1234567890', 'FreshMart'],
        ['BRI', '0987654321', 'FreshMart'],
    ],
    // true = tampilkan tombol simulasi berhasil/gagal (untuk demo). Matikan di produksi.
    'payment_simulation' => true,
    // Batas waktu bayar pesanan non-COD (jam). Lewat batas, pesanan dibatalkan otomatis dan stok dikembalikan.
    'payment_deadline_hours' => 24,
    'category_desc' => [
        'sayuran' => 'Bayam, kangkung, wortel, tomat, dll',
        'buah-buahan' => 'Mangga, pisang, jeruk, semangka, dll',
        'bahan-pangan' => 'Beras, jagung, kedelai, kacang, dll',
        'rempah-bumbu' => 'Jahe, kunyit, bawang, serai, dll',
    ],
];
