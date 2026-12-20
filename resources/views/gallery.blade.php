<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1080px; margin: 24px auto; padding: 0 20px; }
        .hero { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .hero h1 { margin: 0 0 8px; font-size: 24px; color: #1f4e2d; }
        .hero p { margin: 0; color: #555; line-height: 1.5; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; }
        .card { background: #fff; border-radius: 8px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between; }
        .thumb { width: 100%; height: auto;  max-height: none; object-fit: contain; border-radius: 6px; margin-bottom: 10px; background: #eef3ef; padding: 8px; box-sizing: border-box; display: block; }
        .thumb-placeholder { width: 100%; height: 230px; border-radius: 6px; margin-bottom: 10px; background: #eef3ef; color: #5b6d60; font-size: 12px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 8px; box-sizing: border-box; }
        .badge { display: inline-block; background: #e6f0e8; color: #1b4328; font-size: 11px; font-weight: bold; padding: 4px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 8px; }
        .title { font-size: 16px; font-weight: bold; margin: 0 0 6px; color: #1f4e2d; }
        .desc { font-size: 13px; color: #555; line-height: 1.45; margin: 0; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profil.toko') }}">Profil Toko</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            @if (session()->has('user_id') || auth()->check())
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
        <div class="hero">
            <h1>Gallery LokaFlora</h1>
            <p>Kumpulan dokumentasi tanaman hias, pot, media tanam, serta suasana toko.</p>
        </div>

        <div class="grid">
            @foreach ($galleries as $item)
                <div class="card">
                    <div>
                        @if (!empty($item['gambar']) && file_exists(public_path($item['gambar'])))
                            <img src="{{ asset($item['gambar']) }}" alt="{{ $item['judul'] }}" class="thumb">
                        @else
                            <div class="thumb-placeholder">Foto belum tersedia<br>({{ $item['gambar'] }})</div>
                        @endif
                        <h3 class="title">{{ $item['judul'] }}</h3>
                        <p class="desc">{{ $item['keterangan'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>