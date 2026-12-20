<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $artikels = Artikel::orderByDesc('id')->paginate(10);

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create(): View
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $namaGambar = '';
        if ($request->hasFile('gambar')) {
            $tujuan = public_path('image/artikel');
            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($tujuan, $namaGambar);
        }

        Artikel::create([
            'admin_id' => $request->user()->getAuthIdentifier(),
            'judul' => $validated['judul'],
            'gambar' => $namaGambar,
            'konten' => $validated['konten'],
            'total_download' => 0,
            'created_at' => now(),
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $artikel = Artikel::findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $namaGambar = $artikel->gambar ?? '';
        if ($request->hasFile('gambar')) {
            $tujuan = public_path('image/artikel');
            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }
            if (!empty($namaGambar) && File::exists($tujuan . '/' . $namaGambar)) {
                File::delete($tujuan . '/' . $namaGambar);
            }
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($tujuan, $namaGambar);
        }

        $artikel->update([
            'judul' => $validated['judul'],
            'gambar' => $namaGambar,
            'konten' => $validated['konten'],
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $artikel = Artikel::findOrFail($id);
        $tujuan = public_path('image/artikel');

        if (!empty($artikel->gambar) && File::exists($tujuan . '/' . $artikel->gambar)) {
            File::delete($tujuan . '/' . $artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
