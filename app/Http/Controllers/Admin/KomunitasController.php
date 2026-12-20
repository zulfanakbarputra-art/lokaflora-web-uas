<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komunitas;
use App\Models\KomunitasKomentar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KomunitasController extends Controller
{
    public function index(Request $request): View
    {
        $query = Komunitas::with(['user', 'komentar.user']);

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('love')) {
            if ($request->love === '1') {
                $query->where('love_admin', 1);
            } elseif ($request->love === '0') {
                $query->where('love_admin', 0);
            }
        }

        $postingan = $query->orderByDesc('created_at')->orderByDesc('id')->get();

        return view('admin.komunitas.index', [
            'postingan' => $postingan,
        ]);
    }

    public function toggleLove(int $id): RedirectResponse
    {
        $post = Komunitas::findOrFail($id);
        $post->love_admin = $post->love_admin ? 0 : 1;
        $post->save();

        $pesan = $post->love_admin
            ? 'Berhasil memberikan love admin pada postingan "' . $post->judul . '".'
            : 'Love admin dihapus dari postingan "' . $post->judul . '".';

        return back()->with('success', $pesan);
    }

    public function storeKomentar(Request $request, int $id): RedirectResponse
    {
        $post = Komunitas::findOrFail($id);

        $validated = $request->validate([
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        KomunitasKomentar::create([
            'komunitas_id' => $post->id,
            'user_id' => $request->user()->getAuthIdentifier(), 
            'komentar' => trim($validated['komentar']),
        ]);

        return back()->with('success', 'Komentar apresiasi admin berhasil ditambahkan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $post = Komunitas::findOrFail($id);

        if (!empty($post->gambar)) {
            $filePath = public_path('image/komunitas/' . $post->gambar);
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $post->delete();

        return back()->with('success', 'Postingan komunitas berhasil dihapus.');
    }
}