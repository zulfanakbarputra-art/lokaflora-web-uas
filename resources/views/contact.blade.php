<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 760px; margin: 24px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card h1 { margin: 0 0 8px; font-size: 22px; color: #1f4e2d; }
        .card p.subtitle { margin: 0 0 20px; font-size: 14px; color: #555; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #1f4e2d; }
        input[type="text"], input[type="email"], textarea { width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: Arial, sans-serif; }
        textarea { min-height: 120px; resize: vertical; }
        .btn-submit { background: #2b6e3f; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-size: 14px; cursor: pointer; }
        .btn-submit:hover { background: #225832; }
        .alert-success { background: #e6f4ea; color: #1b5e20; border: 1px solid #a5d6a7; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-error ul { margin: 0; padding-left: 18px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('profil.toko') }}">Profil Toko</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact Us</a>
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
        <div class="card">
            <h1>Contact Us</h1>
            <p class="subtitle">Kirim pertanyaan, saran, atau informasi stok tanaman kepada tim kami.</p>

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" required>{{ old('pesan') }}</textarea>
                </div>

                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>
    </div>
</body>
</html>