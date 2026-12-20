<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 14px; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 920px; margin: 28px auto; padding: 0 20px; }
        .detail-card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; align-items: start; }
        .detail-img { width: 100%; max-height: 340px; object-fit: cover; border-radius: 8px; background: #eef3ef; }
        .detail-placeholder { width: 100%; height: 280px; border-radius: 8px; background: #eef3ef; color: #5b6d60; font-size: 13px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 12px; box-sizing: border-box; }
        .badge { display: inline-block; background: #e6f0e8; color: #1b4328; font-size: 11px; font-weight: bold; padding: 4px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; margin: 0 0 10px; color: #1f4e2d; }
        .price { font-size: 20px; font-weight: bold; color: #2b6e3f; margin-bottom: 14px; }
        .status { font-size: 13px; color: #555; margin-bottom: 16px; }
        .desc { font-size: 14px; color: #444; line-height: 1.6; margin-bottom: 24px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-back { display: inline-block; background: #eef3ef; color: #1f4e2d; text-decoration: none; padding: 9px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; }
        .btn-back:hover { background: #dce7de; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            @if (session()->has('user_id') || auth()->check())
                <a href="{{ route('transaksi.index') }}">Transaksi Kamu</a>
                <a href="{{ route('profil.user') }}">Profil Kamu</a>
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
        <div class="detail-card">
            <div>
                @php
                    $imgPath = 'image/produk/' . $produk->gambar;
                @endphp

                @if (!empty($produk->gambar) && file_exists(public_path($imgPath)))
                    <img src="{{ asset($imgPath) }}" alt="{{ $produk->nama_produk }}" class="detail-img">
                @else
                    <div class="detail-placeholder">Tanpa Foto ({{ $produk->gambar }})</div>
                @endif
            </div>

            <div>
                <span class="badge">{{ str_replace('_', ' ', $produk->kategori) }}</span>
                <h1 class="title">{{ $produk->nama_produk }}</h1>
                <div class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                <div class="status">Status: <strong>{{ ucfirst($produk->status) }}</strong></div>
                <p class="desc">{{ $produk->deskripsi }}</p>

                <div class="actions">
                    <a href="{{ route('home') }}" class="btn-back">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>