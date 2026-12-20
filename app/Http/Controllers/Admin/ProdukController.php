<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    private array $categories = [
        'tanaman' => 'Tanaman',
        'pupuk' => 'Pupuk',
        'pot' => 'Pot',
        'media_tanam' => 'Media Tanam',
        'peralatan' => 'Peralatan', // sesuaikan jika di enum database berbeda
    ];

    public function index(Request $request): View
    {
        $query = Produk::query();

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['tersedia', 'habis'], true)) {
            $query->where('status', $request->status);
        }

        $produks = $query->orderByDesc('id')->get();

        return view('admin.produk.index', [
            'produks' => $produks,
            'categories' => $this->categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.produk.create', [
            'categories' => $this->categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedCategories = implode(',', array_keys($this->categories));

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', "in:{$allowedCategories}"],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'in:tersedia,habis'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambarName = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambarName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image/produk'), $gambarName);
        }

        Produk::create([
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'],
            'status' => $validated['status'],
            'gambar' => $gambarName,
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $produk = Produk::findOrFail($id);

        return view('admin.produk.edit', [
            'produk' => $produk,
            'categories' => $this->categories,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);
        $allowedCategories = implode(',', array_keys($this->categories));

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', "in:{$allowedCategories}"],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'in:tersedia,habis'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambarName = $produk->gambar;

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && file_exists(public_path('image/produk/' . $produk->gambar))) {
                @unlink(public_path('image/produk/' . $produk->gambar));
            }

            $file = $request->file('gambar');
            $gambarName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image/produk'), $gambarName);
        }

        $produk->update([
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'],
            'status' => $validated['status'],
            'gambar' => $gambarName,
        ]);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && file_exists(public_path('image/produk/' . $produk->gambar))) {
            @unlink(public_path('image/produk/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}