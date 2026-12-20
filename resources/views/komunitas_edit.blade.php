<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postingan Komunitas - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 680px; margin: 28px auto; padding: 0 20px; }
        .box { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 16px; font-size: 21px; color: #1f4e2d; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #1f4e2d; margin-bottom: 5px; }
        input[type="text"], input[type="file"], textarea { width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: Arial, sans-serif; }
        textarea { min-height: 100px; resize: vertical; }
        .preview { width: 100%; max-height: 240px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; background: #eef3ef; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-primary { background: #2b6e3f; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; }
        .btn-primary:hover { background: #225832; }
        .btn-back { background: #eef3ef; color: #1f4e2d; text-decoration: none; padding: 9px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; }
        .btn-back:hover { background: #dce7de; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('komunitas.index') }}">Komunitas</a>
            <a href="{{ route('transaksi.index') }}">Transaksi Kamu</a>
            <a href="{{ route('profil.user') }}">Profil Kamu</a>
        </nav>
    </header>

    <div class="container">
        <div class="box">
            <h1>Edit Postingan Komunitas</h1>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('komunitas.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="judul">Judul Postingan</label>
                    <input type="text" id="judul" name="judul" maxlength="150" value="{{ old('judul', $post->judul) }}" required>
                </div>

                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    @php
                        $imgPath = 'image/komunitas/' . $post->gambar;
                    @endphp
                    @if (!empty($post->gambar) && file_exists(public_path($imgPath)))
                        <img src="{{ asset($imgPath) }}" alt="{{ $post->judul }}" class="preview">
                    @endif
                    <label for="gambar" style="margin-top: 8px;">Ganti Foto (opsional, JPG/PNG/WEBP maks 2MB)</label>
                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Cerita / Catatan Perawatan</label>
                    <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $post->deskripsi) }}</textarea>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('komunitas.index') }}" class="btn-back">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>