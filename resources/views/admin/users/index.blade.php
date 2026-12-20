<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1080px; margin: 24px auto; padding: 0 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
        h1 { margin: 0; font-size: 22px; color: #1f4e2d; }
        .subtitle { margin: 4px 0 0; font-size: 13px; color: #555; }
        .btn-primary { background: #1f4e2d; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; cursor: pointer; }
        .btn-primary:hover { background: #163a21; }
        .box { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .search-form { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; align-items: center; }
        .search-form input { padding: 8px 12px; border: 1px solid #cbd5ce; border-radius: 6px; min-width: 240px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eef2ef; }
        th { color: #1f4e2d; background: #f8faf8; }
        .badge-role { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; background: #e6f0e8; color: #1f4e2d; }
        .actions { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .btn-edit { background: #e6f0e8; color: #1f4e2d; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; }
        .btn-delete { background: #fde8ef; color: #ad1457; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; }
        .alert-success { background: #e6f4ea; color: #137333; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .alert-error { background: #fce8e6; color: #c5221f; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('home') }}">Lihat Toko</a>
            <a href="{{ route('admin.komunitas.index') }}">Lihat Komunitas</a>
            <a href="{{ route('admin.produk.index') }}">Kelola Produk</a>
            <a href="{{ route('admin.transaksi.index') }}">Kelola Transaksi</a>
            <a href="{{ route('admin.artikel.index') }}">Kelola Artikel</a>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <div class="top-bar">
            <div>
                <h1>Kelola User Terdaftar</h1>
                <p class="subtitle">Fokus pada kontrol role, reset password, pembuatan akun staf/admin, dan penghapusan akun.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary">+ Buat Akun Baru</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="box">
            <form method="GET" action="{{ route('admin.users.index') }}" class="search-form">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email{{ $hasRole ? ', atau role' : '' }}...">
                <button type="submit" class="btn-primary">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn-edit">Reset</a>
                @endif
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        @if ($hasRole)
                            <th>Role</th>
                        @endif
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->email }}</td>
                            @if ($hasRole)
                                <td><span class="badge-role">{{ $user->role ?? 'user' }}</span></td>
                            @endif
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-edit">Akses / Reset</a>
                                    @if ((int) \Illuminate\Support\Facades\Auth::id() !== (int) $user->id)
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user {{ $user->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $hasRole ? 5 : 4 }}">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top: 14px;">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</body>
</html>
