<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\Komunitas;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlantShopSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $user = User::where('role', 'user')->first() ?? $admin;

        $produks = [
            [
                'nama_produk' => 'Monstera Deliciosa',
                'kategori' => 'tanaman',
                'harga' => 85000,
                'deskripsi' => 'Tanaman hias daun belah populer yang cocok untuk ruangan terang dengan cahaya tidak langsung.',
                'gambar' => 'MonsteraDeliciosa.jpg',
                'status' => 'tersedia',
            ],
            [
                'nama_produk' => 'Pupuk Organik Cair Tanaman Hias',
                'kategori' => 'pupuk',
                'harga' => 25000,
                'deskripsi' => 'Nutrisi cair berbasis bahan organik untuk menyuburkan daun dan memperkuat perakaran.',
                'gambar' => 'pupuk cair.jpg',
                'status' => 'tersedia',
            ],
            [
                'nama_produk' => 'Pot Terracotta Klasik 18 cm',
                'kategori' => 'pot',
                'harga' => 30000,
                'deskripsi' => 'Pot tanah liat dengan sirkulasi udara baik untuk menjaga kelembapan media tanam.',
                'gambar' => 'Pot.jpg',
                'status' => 'tersedia',
            ],
            [
                'nama_produk' => 'Media Tanam Sekam Bakar & Kompos',
                'kategori' => 'media_tanam',
                'harga' => 20000,
                'deskripsi' => 'Campuran poros dan subur yang ideal untuk berbagai jenis tanaman hias pot.',
                'gambar' => 'sekam bakar.jpg',
                'status' => 'tersedia',
            ],
        ];

        foreach ($produks as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }

        if ($admin) {
            $artikels = [
                [
                    'admin_id' => $admin->id,
                    'judul' => 'Tips Merawat Tanaman Indoor agar Tetap Segar',
                    'gambar' => 'artikel-indoor.jpg',
                    'konten' => 'Atur penyiraman sesuai kelembapan media tanam, pastikan pencahayaan cukup, dan bersihkan debu pada daun secara berkala.',
                    'total_download' => 0,
                ],
                [
                    'admin_id' => $admin->id,
                    'judul' => 'Memilih Media Tanam yang Tepat untuk Tanaman Pot',
                    'gambar' => 'artikel-media.jpg',
                    'konten' => 'Media tanam yang poros mencegah akar membusuk sekaligus tetap menyimpan nutrisi penting bagi pertumbuhan tanaman.',
                    'total_download' => 0,
                ],
            ];

            foreach ($artikels as $artikel) {
                Artikel::firstOrCreate(
                    ['judul' => $artikel['judul']],
                    $artikel
                );
            }
        }

        if ($user) {
            Komunitas::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'judul' => 'Sharing Pengalaman Repotting Monstera',
                ],
                [
                    'user_id' => $user->id,
                    'judul' => 'Sharing Pengalaman Repotting Monstera',
                    'deskripsi' => 'Setelah mengganti media tanam dengan campuran sekam bakar dan kompos, tunas baru mulai tumbuh lebih cepat.',
                    'gambar' => 'komunitas-monstera.jpg',
                    'love_admin' => 0,
                ]
            );
        }
    }
}