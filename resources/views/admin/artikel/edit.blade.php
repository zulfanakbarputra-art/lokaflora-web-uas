<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav a { color: #fff; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .container { max-width: 780px; margin: 28px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 18px; font-size: 22px; color: #1f4e2d; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #1f4e2d; margin-bottom: 6px; }
        input[type="text"], input[type="file"], textarea { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5ce; border-radius: 7px; font-size: 14px; font-family: Arial, sans-serif; }
        textarea { min-height: 220px; resize: vertical; }
        .preview { width: 180px; height: 115px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; display: block; border: 1px solid #d5dfd8; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .actions { display: flex; gap: 10px; }
        .btn { padding: 10px 18px; border-radius: 7px; font-size: 14px; font-weight: bold; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #1f4e2d; color: #fff; }
        .btn-secondary { background: #eef5f0; color: #1f4e2d; border: 1px solid #b8d0c0; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.artikel.index') }}">Kembali ke Daftar</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h1>Edit Artikel</h1>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" maxlength="150" required>
                </div>

                <div class="form-group">
                    <label for="gambar">Ganti Gambar Artikel (opsional, maks. 2MB)</label>
                    @php
                        $gambarFile = $artikel->gambar ?? '';
                        $adaGambar = $gambarFile !== '' && file_exists(public_path('image/artikel/' . $gambarFile));
                    @endphp
                    @if ($adaGambar)
                        <img src="{{ asset('image/artikel/' . $gambarFile) }}" alt="{{ $artikel->judul }}" class="preview">
                    @endif
                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="form-group">
                    <label for="konten">Konten Artikel</label>
                    <textarea id="konten" name="konten" required>{{ old('konten', $artikel->konten) }}</textarea>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
