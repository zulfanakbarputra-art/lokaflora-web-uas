<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $transaksi = Transaksi::with('produk')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        return view('transaksi', compact('transaksi'));
    }

    public function create(int $id): View
    {
        $produk = Produk::findOrFail($id);

        return view('pesan', compact('produk'));
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat_kirim' => ['required', 'string'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'metode_bayar' => ['required', 'string', 'max:50'],
        ]);

        $totalHarga = (int) $produk->harga * (int) $validated['jumlah'];
        $kodeTransaksi = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);

        $transaksi = Transaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'user_id' => Auth::id(),
            'produk_id' => $produk->id,
            'nama_pembeli' => $validated['nama_pembeli'],
            'no_telp' => $validated['no_telp'],
            'alamat_kirim' => $validated['alamat_kirim'],
            'jumlah' => (int) $validated['jumlah'],
            'total_harga' => $totalHarga,
            'metode_bayar' => $validated['metode_bayar'],
            'status_transaksi' => 'pending',
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Pesanan berhasil dibuat dengan kode ' . $transaksi->kode_transaksi . '.');
    }
}