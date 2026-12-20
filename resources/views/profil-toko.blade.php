<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Toko - {{ $storeProfile['nama_toko'] }}</title>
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
        .grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .card h2 { margin: 0 0 12px; font-size: 18px; color: #1f4e2d; }
        .card p { margin: 0 0 12px; color: #444; line-height: 1.6; font-size: 14px; }
        .card ul { margin: 8px 0 0; padding-left: 20px; color: #444; line-height: 1.6; font-size: 14px; }
        .info-item { margin-bottom: 12px; font-size: 14px; color: #444; line-height: 1.5; }
        .info-label { font-weight: bold; color: #1f4e2d; display: block; margin-bottom: 2px; }
        .btn { display: inline-block; background: #2b6e3f; color: #fff; text-decoration: none; padding: 9px 14px; border-radius: 6px; font-size: 13px; margin-top: 6px; }
        .btn:hover { background: #225832; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profil.toko') }}">Profil Toko</a>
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
            <h1>{{ $storeProfile['nama_toko'] }}</h1>
            <p>{{ $storeProfile['tagline'] }}</p>
        </div>

        <div class="grid">
            <div>
                <div class="card">
                    <h2>Tentang Toko</h2>
                    <p>{{ $storeProfile['deskripsi'] }}</p>
                </div>

            <div>
                <div class="card">
                    <h2>Informasi &amp; Kontak</h2>
                    <div class="info-item">
                        <span class="info-label">Alamat</span>
                        {{ $storeProfile['alamat'] }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jam Operasional</span>
                        {{ $storeProfile['jam_buka'] }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        {{ $storeProfile['email'] }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Telepon</span>
                        {{ $storeProfile['telepon'] }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>