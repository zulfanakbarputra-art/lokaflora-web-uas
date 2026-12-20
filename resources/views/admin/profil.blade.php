<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 980px; margin: 28px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: 280px 1fr; gap: 22px; align-items: start; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } }
        .card { background: #fff; border-radius: 12px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .side-card { text-align: center; }
        .avatar { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 3px solid #1f4e2d; background: #eef3ef; margin: 0 auto 12px; display: block; }
        .avatar-placeholder { width: 130px; height: 130px; border-radius: 50%; background: #eef3ef; color: #1f4e2d; border: 3px solid #1f4e2d; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 28px; margin: 0 auto 12px; }
        .role-badge { display: inline-block; background: #e3f6ea; color: #1f4e2d; font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 999px; margin-top: 8px; }
        h2 { margin: 0 0 16px; font-size: 20px; color: #1f4e2d; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #1f4e2d; margin-bottom: 6px; }
        input[type="text"], input[type="file"], textarea { width: 100%; box-sizing: border-box; padding: 9px 11px; border: 1px solid #cbd5ce; border-radius: 7px; font-size: 14px; font-family: Arial, sans-serif; background: #fff; }
        textarea { min-height: 85px; resize: vertical; }
        .btn-primary { background: #1f4e2d; color: #fff; border: none; padding: 10px 18px; border-radius: 7px; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn-primary:hover { background: #173c22; }
        .alert-success { background: #e3f6ea; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .muted { font-size: 12px; color: #666; margin: 4px 0; word-break: break-word; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.komunitas.index') }}">Komunitas</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="grid">
            <div class="card side-card">
                @php
                    $namaUser = $user->nama ?? $user->name ?? 'Admin';
                    $fotoFile = $user->photo ?? $user->foto ?? $user->avatar ?? null;
                @endphp

                @if (!empty($fotoFile) && file_exists(public_path('image/profil/' . $fotoFile)))
                    <img src="{{ asset('image/profil/' . $fotoFile) }}" alt="{{ $namaUser }}" class="avatar">
                @else
                    <div class="avatar-placeholder">{{ strtoupper(substr($namaUser, 0, 1)) }}</div>
                @endif

                <div style="font-weight:bold; font-size:16px;">{{ $namaUser }}</div>
                <div class="muted">{{ $user->email ?? '' }}</div>
                @if (!empty($user->telp))
                    <div class="muted">{{ $user->telp }}</div>
                @endif
                @if (!empty($user->alamat))
                    <div class="muted">{{ $user->alamat }}</div>
                @endif
                <span class="role-badge">Role: {{ strtoupper($user->role ?? 'ADMIN') }}</span>
            </div>

            <div class="card">
                <h2>Edit Profil</h2>
                <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama ?? $user->name ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="telp">No. Telepon</label>
                        <input type="text" id="telp" name="telp" value="{{ old('telp', $user->telp ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="foto">Ganti Foto Profil (opsional, maks. 2MB)</label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>