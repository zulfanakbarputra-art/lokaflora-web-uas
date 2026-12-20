<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LokaFlora</title>
    <style>
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1080px; width: 100%; box-sizing: border-box; margin: 24px auto; padding: 0 20px; flex: 1; }
        .toolbar { background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .filters { display: flex; gap: 8px; flex-wrap: wrap; }
        .filter-btn { padding: 6px 12px; border-radius: 20px; border: 1px solid #2b6e3f; color: #2b6e3f; text-decoration: none; font-size: 13px; }
        .filter-btn.active, .filter-btn:hover { background: #2b6e3f; color: #fff; }
        .search-form { display: flex; gap: 8px; }
        .search-form input { padding: 7px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; }
        .search-form button { padding: 7px 14px; background: #2b6e3f; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; }
        .card { background: #fff; border-radius: 8px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between; }
        .thumb { width: 100%; height: auto;  max-height: none; object-fit: contain; border-radius: 6px; margin-bottom: 10px; background: #eef3ef; padding: 8px; box-sizing: border-box; display: block; }
        .thumb-placeholder { width: 100%; height: 150px; border-radius: 6px; margin-bottom: 10px; background: #eef3ef; color: #5b6d60; font-size: 12px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 8px; box-sizing: border-box; }
        .badge { display: inline-block; background: #e6f0e8; color: #1b4328; font-size: 11px; font-weight: bold; padding: 4px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 8px; }
        .title { font-size: 16px; font-weight: bold; margin: 0 0 6px; color: #1f4e2d; }
        .price { font-size: 15px; font-weight: bold; color: #2b6e3f; margin-bottom: 8px; }
        .desc { font-size: 13px; color: #555; line-height: 1.45; margin-bottom: 14px; }
        .meta { font-size: 12px; color: #666; margin-bottom: 12px; }
        .btn-detail { display: inline-block; text-align: center; background: #2b6e3f; color: #fff; text-decoration: none; padding: 8px 12px; border-radius: 6px; font-size: 13px; }
        .btn-detail:hover { background: #225832; }
        .btn-pesan { display: inline-block; text-align: center; background: #1f4e2d; color: #fff; text-decoration: none; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; }
        .btn-pesan:hover { background: #163a21; }
        .empty { background: #fff; padding: 32px; text-align: center; border-radius: 8px; color: #666; }
        footer { background: #1f4e2d; color: #fff; padding: 14px 24px; margin-top: 32px; display: flex; justify-content: flex-end; align-items: center; }
        .footer-nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .footer-nav a { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .footer-nav a:hover { background: rgba(255,255,255,0.14); }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            @if (session()->has('user_id') || auth()->check())
                <a href="{{ route('profil.user') }}">Profil Kamu</a>
                <a href="{{ route('komunitas.index') }}">Komunitas</a>
                <a href="{{ route('transaksi.index') }}">Transaksi Kamu</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endif
        </nav>
    </header>

    <div class="container">
        <div class="toolbar">
            <div class="filters">
                <a href="{{ route('home') }}" class="filter-btn {{ empty($kategoriAktif) ? 'active' : '' }}">Semua</a>
                <a href="{{ route('home', ['kategori' => 'tanaman']) }}" class="filter-btn {{ ($kategoriAktif ?? '') === 'tanaman' ? 'active' : '' }}">Tanaman</a>
                <a href="{{ route('home', ['kategori' => 'pupuk']) }}" class="filter-btn {{ ($kategoriAktif ?? '') === 'pupuk' ? 'active' : '' }}">Pupuk</a>
                <a href="{{ route('home', ['kategori' => 'pot']) }}" class="filter-btn {{ ($kategoriAktif ?? '') === 'pot' ? 'active' : '' }}">Pot</a>
                <a href="{{ route('home', ['kategori' => 'media_tanam']) }}" class="filter-btn {{ ($kategoriAktif ?? '') === 'media_tanam' ? 'active' : '' }}">Media Tanam</a>
            </div>

            <form action="{{ route('home') }}" method="GET" class="search-form">
                @if (!empty($kategoriAktif))
                    <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                @endif
                <input type="text" name="q" value="{{ $keyword ?? '' }}" placeholder="Cari tanaman, pot, pupuk...">
                <button type="submit">Cari</button>
            </form>
        </div>

        @if ($produks->count() > 0)
            <div class="grid">
                @foreach ($produks as $produk)
                    <div class="card">
                        @php
                            $imgPath = 'image/produk/' . $produk->gambar;
                        @endphp

                        @if (!empty($produk->gambar) && file_exists(public_path($imgPath)))
                            <img src="{{ asset($imgPath) }}" alt="{{ $produk->nama_produk }}" class="thumb">
                        @else
                            <div class="thumb-placeholder">Tanpa Foto ({{ $produk->gambar }})</div>
                        @endif
                        <div>
                            <span class="badge">{{ str_replace('_', ' ', $produk->kategori) }}</span>
                            <h3 class="title">{{ $produk->nama_produk }}</h3>
                            <div class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                            <p class="desc">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 100) }}</p>
                        </div>
                        <div>
                            <div class="meta">Status: <strong>{{ ucfirst($produk->status) }}</strong></div>
                            <div class="actions" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                <a href="{{ route('produk.show', $produk->id) }}" class="btn-detail">Lihat Detail</a>
                                @if (session()->has('user_id') || auth()->check())
                                    <a href="{{ route('transaksi.create', $produk->id) }}" class="btn-pesan">Pesan Sekarang</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-pesan">Pesan Sekarang</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">Produk tidak ditemukan.</div>
        @endif
    </div>

    <footer>
        <div class="footer-nav">
            <a href="{{ route('profil.toko') }}">Profil Toko</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact Us</a>
            <a href="{{ route('artikel.index') }}">Artikel</a>
        </div>
    </footer>
</body>
</html>