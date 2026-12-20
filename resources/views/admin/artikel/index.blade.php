<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1120px; margin: 28px auto; padding: 0 20px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        h1 { margin: 0; font-size: 22px; color: #1f4e2d; }
        .card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #e6ece8; text-align: left; vertical-align: middle; }
        th { background: #f4f8f5; color: #1f4e2d; font-size: 13px; }
        .thumb { width: 72px; height: 48px; object-fit: cover; border-radius: 6px; background: #eef3ef; display: block; }
        .thumb-empty { width: 72px; height: 48px; border-radius: 6px; background: #eef3ef; color: #556; font-size: 11px; display: flex; align-items: center; justify-content: center; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 7px 12px; border-radius: 7px; font-size: 13px; font-weight: bold; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #1f4e2d; color: #fff; }
        .btn-edit { background: #eef5f0; color: #1f4e2d; border: 1px solid #b8d0c0; }
        .btn-danger { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #e3f6ea; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .pagination-wrap { margin-top: 18px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.artikel.index') }}">Artikel</a>
            <a href="{{ route('artikel.index') }}" target="_blank">Lihat Publik</a>
            <a href="{{ route('admin.profil.edit') }}">Profil</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <div class="page-head">
            <h1>Kelola Artikel</h1>
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 90px;">Gambar</th>
                        <th>Judul</th>
                        <th style="width: 110px;">Download</th>
                        <th style="width: 130px;">Tanggal</th>
                        <th style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($artikels as $index => $artikel)
                        @php
                            $gambarFile = $artikel->gambar ?? '';
                            $adaGambar = $gambarFile !== '' && file_exists(public_path('image/artikel/' . $gambarFile));
                        @endphp
                        <tr>
                            <td>{{ $artikels->firstItem() + $index }}</td>
                            <td>
                                @if ($adaGambar)
                                    <img src="{{ asset('image/artikel/' . $gambarFile) }}" alt="{{ $artikel->judul }}" class="thumb">
                                @else
                                    <div class="thumb-empty">No Img</div>
                                @endif
                            </td>
                            <td><strong>{{ $artikel->judul }}</strong></td>
                            <td>{{ (int) ($artikel->total_download ?? 0) }}x</td>
                            <td>{{ optional($artikel->created_at)->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-edit" target="_blank">Lihat</a>
                                    <a href="{{ route('admin.artikel.edit', $artikel->id) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#666; padding:24px;">Belum ada artikel. Klik <strong>+ Tambah Artikel</strong> untuk membuat yang pertama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-wrap">
                {{ $artikels->links() }}
            </div>
        </div>
    </div>
</body>
</html>
