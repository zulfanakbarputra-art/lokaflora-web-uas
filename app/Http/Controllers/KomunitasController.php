<?php

namespace App\Http\Controllers;

use App\Models\Komunitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class KomunitasController extends Controller
{
    public function index(): View
    {
        $posts = Komunitas::with(['user', 'komentar.user'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('komunitas', compact('posts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('gambar');
        $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $tujuan = public_path('image/komunitas');

        if (!File::exists($tujuan)) {
            File::makeDirectory($tujuan, 0755, true);
        }

        $file->move($tujuan, $namaFile);

        Komunitas::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $namaFile,
            'love_admin' => false,
        ]);

        return redirect()
            ->route('komunitas.index')
            ->with('success', 'Postingan komunitas berhasil dibagikan!');
    }

    public function edit(int $id): View
    {
        $post = Komunitas::where('user_id', Auth::id())->findOrFail($id);

        return view('komunitas_edit', compact('post'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $post = Komunitas::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $namaFile = $post->gambar;

        if ($request->hasFile('gambar')) {
            $tujuan = public_path('image/komunitas');
            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            if (!empty($post->gambar) && File::exists($tujuan . '/' . $post->gambar)) {
                File::delete($tujuan . '/' . $post->gambar);
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($tujuan, $namaFile);
        }

        $post->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $namaFile,
        ]);

        return redirect()
            ->route('komunitas.index')
            ->with('success', 'Postingan komunitas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $post = Komunitas::where('user_id', Auth::id())->findOrFail($id);

        $pathGambar = public_path('image/komunitas/' . $post->gambar);
        if (!empty($post->gambar) && File::exists($pathGambar)) {
            File::delete($pathGambar);
        }

        $post->delete();

        return redirect()
            ->route('komunitas.index')
            ->with('success', 'Postingan komunitas berhasil dihapus.');
    }
}