<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $artikels = Artikel::orderByDesc('id')->paginate(9);

        return view('artikel.index', compact('artikels'));
    }

    public function show(int $id): View
    {
        $artikel = Artikel::findOrFail($id);

        return view('artikel.show', compact('artikel'));
    }

    public function download(Request $request, int $id): StreamedResponse
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->increment('total_download');

        $format = $request->query('format', 'txt');
        $filenameBase = Str::slug($artikel->judul) ?: 'artikel-' . $artikel->id;
        $kontenBersih = trim(strip_tags($artikel->konten));
        $tanggal = $artikel->created_at ? $artikel->created_at->format('d M Y') : '-';

        if ($format === 'md') {
            $filename = $filenameBase . '.md';
            $body = "# {$artikel->judul}\n\n"
                . "Tanggal: {$tanggal}\n\n"
                . $kontenBersih . "\n";
        } else {
            $filename = $filenameBase . '.txt';
            $body = $artikel->judul . "\n"
                . str_repeat('=', mb_strlen($artikel->judul)) . "\n"
                . "Tanggal: {$tanggal}\n\n"
                . $kontenBersih . "\n";
        }

        return response()->streamDownload(function () use ($body) {
            echo $body;
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
