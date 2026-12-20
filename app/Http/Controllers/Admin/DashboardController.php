<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Komunitas;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProduk = Produk::count();
        $totalPengguna = User::count();
        $totalKomunitas = Komunitas::count();
        $totalTransaksi = Transaksi::count();
        $totalArtikel = class_exists(Artikel::class) ? Artikel::count() : 0;
        $totalPendapatan = (int) Transaksi::where('status_transaksi', '!=', 'batal')->sum('total_harga');

        $recentPosts = Komunitas::with('user')
            ->latest('id')
            ->take(5)
            ->get();

        $produkPerKategori = Produk::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $transaksiPerStatus = Transaksi::selectRaw('status_transaksi, COUNT(*) as total')
            ->groupBy('status_transaksi')
            ->pluck('total', 'status_transaksi');

        $stats = [
            'total_produk' => $totalProduk,
            'total_user' => $totalPengguna,
            'total_komunitas' => $totalKomunitas,
            'total_transaksi' => $totalTransaksi,
        ];

        $laporanModul = [
            ['modul' => 'Produk', 'jumlah' => $totalProduk, 'keterangan' => 'Katalog tanaman, pot, pupuk, media'],
            ['modul' => 'Pengguna', 'jumlah' => $totalPengguna, 'keterangan' => 'Akun terdaftar di sistem'],
            ['modul' => 'Komunitas', 'jumlah' => $totalKomunitas, 'keterangan' => 'Postingan & diskusi pengguna'],
            ['modul' => 'Transaksi', 'jumlah' => $totalTransaksi, 'keterangan' => 'Total pesanan masuk'],
            ['modul' => 'Artikel', 'jumlah' => $totalArtikel, 'keterangan' => 'Panduan perawatan tanaman'],
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentPosts',
            'totalProduk',
            'totalPengguna',
            'totalKomunitas',
            'totalTransaksi',
            'totalArtikel',
            'totalPendapatan',
            'produkPerKategori',
            'transaksiPerStatus',
            'laporanModul'
        ));
    }
}
