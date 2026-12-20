<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1120px; margin: 24px auto; padding: 0 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        h1 { margin: 0; font-size: 22px; color: #1f4e2d; }
        .btn-primary { background: #1f4e2d; color: #fff; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-primary:hover { background: #163b21; }
        .card { background: #fff; border-radius: 10px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 18px; }
        .filter-form { display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-form input, .filter-form select { padding: 8px 10px; border: 1px solid #cbd5ce; border-radius: 6px; font-size: 13px; }
        .btn-secondary { background: #eef3ef; color: #1f4e2d; border: 1px solid #c9d6cc; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eef2ef; vertical-align: middle; }
        th { background: #f8faf8; color: #1f4e2d; }
        .thumb { width: 54px; height: 54px; object-fit: cover; border-radius: 6px; background: #eef2ef; }
        .badge-ok { background: #e3f6ea; color: #166534; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; }
        .badge-habis { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; }
        .actions { display: flex; gap: 6px; }
        .btn-edit { background: #fef3c7; color: #92400e; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-size: 12px; }
        .btn-del { background: #fee2e2; color: #991b1b; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px; cursor: pointer; }
        .alert-success { background: #e3f6ea; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}">Kelola Produk</a>
            <a href="{{ route('home') }}">Lihat Toko</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <div class="top-bar">
            <h1>Kelola Produk</h1>
            <a href="{{ route('admin.produk.create') }}" class="btn-primary">+ Tambah Produk</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('admin.produk.index') }}" class="filter-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kategori...">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.produk.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        <div class="card">
            @if ($produks->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $item)
                            <tr>
                                <td>
                                    @if ($item->gambar)
                                        <img src="{{ asset('image/produk/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="thumb">
                                    @else
                                        <span style="color:#888; font-size:12px;">-</span>
                                    @endif
                                </td>
                                <td><strong>{{ $item->nama_produk }}</strong></td>
                                <td>{{ $categories[$item->kategori] ?? $item->kategori }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->status === 'tersedia')
                                        <span class="badge-ok">Tersedia</span>
                                    @else
                                        <span class="badge-habis">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.produk.edit', $item->id) }}" class="btn-edit">Edit</a>
                                        <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-del">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="margin:0; font-size:13px; color:#666;">Belum ada data produk.</p>
            @endif
        </div>
    </div>
</body>
</html>