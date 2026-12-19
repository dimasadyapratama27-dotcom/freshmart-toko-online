<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Request $r, string $slug)
    {
        $name = config('kmp.name');
        $pages = [
            'tentang-kami' => ['Tentang Kami', $name.' adalah toko bahan segar online: sayuran, buah, bahan pangan, dan rempah langsung dari petani mitra '.config('kmp.partner').' ke meja Anda.'],
            'cara-pembelian' => ['Cara Pemesanan', 'Pilih produk, tekan tombol keranjang, buka Keranjang lalu Checkout, isi alamat dan metode pembayaran. Kami konfirmasi pesanan dan jadwal pengiriman.'],
            'pengiriman' => ['Pengiriman', 'Pesanan sebelum pukul 14.00 dikirim di hari yang sama. Pesanan setelahnya dikirim keesokan harinya.'],
            'bantuan' => ['Bantuan', 'Butuh bantuan? Hubungi kami lewat WhatsApp di '.config('kmp.phone').' atau email '.config('kmp.email').'. Lihat juga halaman FAQ untuk pertanyaan yang sering diajukan.'],
            'syarat-ketentuan' => ['Syarat & Ketentuan', 'Dengan berbelanja di '.$name.', Anda menyetujui ketentuan pemesanan, pembayaran, pengiriman, dan pengembalian barang yang berlaku. Isi halaman ini dapat Anda sesuaikan.'],
            'kebijakan-privasi' => ['Kebijakan Privasi', 'Kami menjaga data pribadi pelanggan dan hanya memakainya untuk memproses pesanan. Isi halaman ini dapat Anda sesuaikan.'],
            'lupa-password' => ['Lupa Password', 'Halaman ini tidak memakai reset lewat email. Hubungi admin untuk mengatur ulang password Anda.'],
        ];
        if ($slug === 'faq') {
            return view('page', ['title' => 'FAQ', 'body' => null, 'faqs' => config('shop.faqs')]);
        }
        abort_unless(isset($pages[$slug]), 404);

        return view('page', ['title' => $pages[$slug][0], 'body' => $pages[$slug][1], 'faqs' => []]);
    }
}
