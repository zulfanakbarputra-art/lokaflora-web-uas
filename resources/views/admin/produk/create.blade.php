<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav a { color: #fff; text-decoration: none; font-size: 13px; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; }
        .container { max-width: 720px; margin: 24px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 18px; font-size: 20px; color: #1f4e2d; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        input[type="text"], input[type="number"], select, textarea, input[type="file"] { width: 100%; box-sizing: border-box; padding: 9px 10px; border: 1px solid #cbd5ce; border-radius: 6px; font-size: 13px; }
        textarea { min-height: 90px; }
        .error { color: #b91c1c; font-size: 12px; margin-top: 4px; }
        .btn-submit { background: #1f4e2d; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav><a href="{{ route('admin.produk.index') }}">Kembali</a></nav>
    </header>

    <div class="container">
        <div class="card">
            <h1>Tambah Produk Baru</h1>

            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required>
                    @error('nama_produk') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('kategori') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" min="0" value="{{ old('harga') }}" required>
                    @error('harga') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="habis" {{ old('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                    @error('gambar') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-submit">Simpan Produk</button>
            </form>
        </div>
    </div>
</body>
</html>