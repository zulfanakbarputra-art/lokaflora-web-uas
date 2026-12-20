<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KomunitasController as AdminKomunitasController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KomunitasController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{id}', [HomeController::class, 'show'])->name('produk.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profil-toko', [HomeController::class, 'profilToko'])->name('profil.toko');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');

Route::get('/contact', [PesanController::class, 'create'])->name('contact');
Route::post('/contact', [PesanController::class, 'store'])->name('contact.store');

// Halaman utama komunitas (bisa diakses publik maupun user login)
Route::get('/komunitas', [KomunitasController::class, 'index'])->name('komunitas.index');

// Artikel publik & download (bisa diakses tamu maupun user terdaftar)
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->whereNumber('id')->name('artikel.show');
Route::get('/artikel/{id}/download', [ArtikelController::class, 'download'])->whereNumber('id')->name('artikel.download');

// Route khusus user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.user');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.user.update');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/produk/{id}/pesan', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/produk/{id}/pesan', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::post('/komunitas', [KomunitasController::class, 'store'])->name('komunitas.store');
    Route::get('/komunitas/{id}/edit', [KomunitasController::class, 'edit'])->name('komunitas.edit');
    Route::put('/komunitas/{id}', [KomunitasController::class, 'update'])->name('komunitas.update');
    Route::delete('/komunitas/{id}', [KomunitasController::class, 'destroy'])->name('komunitas.destroy');
});

// Route khusus admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::patch('/transaksi/{id}/status', [AdminTransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');

    Route::get('/komunitas', [AdminKomunitasController::class, 'index'])->name('komunitas.index');
    Route::patch('/komunitas/{id}/love', [AdminKomunitasController::class, 'toggleLove'])->name('komunitas.love');
    Route::post('/komunitas/{id}/komentar', [AdminKomunitasController::class, 'storeKomentar'])->name('komunitas.komentar.store');
    Route::delete('/komunitas/{id}', [AdminKomunitasController::class, 'destroy'])->name('komunitas.destroy');

    Route::get('/profil', [AdminProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');

    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('artikel', AdminArtikelController::class)->except(['show']);
});