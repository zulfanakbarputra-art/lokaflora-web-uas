<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    private array $statuses = [
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    public function index(Request $request): View
    {
        $query = Transaksi::with(['produk', 'user']);

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('nama_pembeli', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%")
                  ->orWhereHas('produk', function ($pq) use ($search) {
                      $pq->where('nama_produk', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && array_key_exists($request->status, $this->statuses)) {
            $query->where('status_transaksi', $request->status);
        }

        $transaksis = $query->orderByDesc('tanggal_transaksi')->orderByDesc('id')->get();

        return view('admin.transaksi.index', [
            'transaksis' => $transaksis,
            'statuses' => $this->statuses,
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $transaksi = Transaksi::findOrFail($id);

        $validated = $request->validate([
            'status_transaksi' => ['required', 'in:pending,diproses,selesai,batal'],
        ]);

        $transaksi->update([
            'status_transaksi' => $validated['status_transaksi'],
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', "Status transaksi {$transaksi->kode_transaksi} berhasil diperbarui menjadi {$this->statuses[$validated['status_transaksi']]}.");
    }
}