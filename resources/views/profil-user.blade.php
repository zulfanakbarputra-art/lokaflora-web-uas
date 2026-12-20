<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 860px; margin: 24px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: 260px 1fr; gap: 20px; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card h1, .card h2 { margin: 0 0 12px; color: #1f4e2d; }
        .card h1 { font-size: 20px; }
        .card h2 { font-size: 17px; }
        .avatar-box { text-align: center; }
        .avatar { width: 130px; height: 130px; object-fit: cover; border-radius: 50%; border: 3px solid #2b6e3f; background: #eef3ef; margin-bottom: 12px; }
        .meta { font-size: 13px; color: #555; margin: 4px 0; word-break: break-word; }
        .badge { display: inline-block; margin-top: 8px; background: #e6f0e8; color: #1b4328; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 999px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #1f4e2d; }
        input[type="text"], input[type="file"], textarea { width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: Arial, sans-serif; }
        textarea { min-height: 95px; resize: vertical; }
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
            @if (auth()->check())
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
        <div class="grid">
            <div class="card avatar-box">
                @php
                    $photoFile = $user->photo ?: 'default.png';
                    $photoUrl = file_exists(public_path('image/profil/' . $photoFile))
                        ? asset('image/profil/' . $photoFile)
                        : asset('image/profil/default.png');
                @endphp
                <img src="{{ $photoUrl }}" alt="Foto {{ $user->nama }}" class="avatar">
                <h2>{{ $user->nama }}</h2>
                <p class="meta">{{ $user->email }}</p>
                <p class="meta">{{ $user->telp }}</p>
                <p class="meta">{{ $user->alamat }}</p>
                <span class="badge">Role: {{ strtoupper($user->role) }}</span>
            </div>

            <div class="card">
                <h1>Edit Profil</h1>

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

                <form action="{{ route('profil.user.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="telp">No. Telepon</label>
                        <input type="text" id="telp" name="telp" value="{{ old('telp', $user->telp) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" required>{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="photo">Ganti Foto Profil (opsional, maks. 2MB)</label>
                        <input type="file" id="photo" name="photo" accept="image/jpg,image/jpeg,image/png,image/webp">
                    </div>

                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>