<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $produks = $query->orderByDesc('id')->get();

        return view('home', [
            'produks' => $produks,
            'kategoriAktif' => $request->kategori,
            'keyword' => $request->q,
        ]);
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.show', [
            'produk' => $produk,
        ]);
    }

    public function profilToko()
    {
       $storeProfile = [
        'nama_toko' => 'Plant Shop',
        'tagline' => 'Tanaman Hias Segar, Media Tanam, Pupuk & Pot Pilihan',
        'deskripsi' => 'Menyediakan beragam tanaman hias indoor dan outdoor beserta perlengkapan perawatannya seperti tanah/media tanam, pupuk, dan pot, dan juga tips merawat tanaman anda agar sehat dan tumbuh subur.',
        'alamat' => 'Jl. Raya Tanjung, Kec. Pagu, Kab. Kediri',
        'jam_buka' => 'Senin – Sabtu, 08.00 – 17.00 WIB',
        'email' => 'halo@plantshop.local',
        'telepon' => '0812-3456-7890',
    ];

    return view('profil-toko', compact('storeProfile')); 
    }

    public function gallery()
{
   $galleries = [
    [
        'judul' => 'Koleksi Tanaman Hias Daun Indoor',
        'gambar' => 'image/gallery/tanaman-daun.jpg',
        'keterangan' => 'Tanaman daun hijau segar yang cocok untuk pencahayaan tidak langsung di dalam ruangan.',
    ],
    [
        'judul' => 'Koleksi pot keramik',
        'gambar' => 'image/gallery/koleksi-pot-keramik.jpg',
        'keterangan' => 'Pilihan pot dengan drainase baik untuk menunjang pertumbuhan akar.',
    ],
    [
        'judul' => 'Beragam tanaman hias bunga',
        'gambar' => 'image/gallery/tanaman-hias-gantung.jpg',
        'keterangan' => 'Tanaman hias bunga yang bisa digantung di tembok rumah anda, sangat cocok untuk mempercantik area indoor maupun outdoor',
    ],
    [
        'judul' => 'Display Toko',
        'gambar' => 'image/gallery/display-toko.jpg',
        'keterangan' => 'Sedikit penampakan display toko kami, yang menampilkan rak-rak berisi tanaman hias siap jual.',
    ],
];


    return view('gallery', compact('galleries'));
}
}