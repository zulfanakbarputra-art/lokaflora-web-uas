<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderasi Komunitas - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1120px; margin: 24px auto; padding: 0 20px; }
        h1 { margin: 0 0 18px; font-size: 22px; color: #1f4e2d; }
        .card { background: #fff; border-radius: 10px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 16px; }
        .filter-form { display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-form input, .filter-form select { padding: 8px 10px; border: 1px solid #cbd5ce; border-radius: 6px; font-size: 13px; }
        .btn-secondary { background: #eef3ef; color: #1f4e2d; border: 1px solid #c9d6cc; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; cursor: pointer; }
        .post-card { display: grid; grid-template-columns: 180px 1fr; gap: 18px; }
        @media (max-width: 720px) { .post-card { grid-template-columns: 1fr; } }
        .post-img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; background: #eef3ef; }
        .post-title { margin: 0 0 6px; font-size: 17px; color: #1f4e2d; }
        .muted { color: #666; font-size: 12px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; align-items: center; }
        .btn-love { border: 1px solid #f43f5e; background: #fff; color: #e11d48; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; font-weight: bold; }
        .btn-love.active { background: #e11d48; color: #fff; }
        .btn-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; }
        .btn-primary { background: #1f4e2d; color: #fff; border: none; padding: 7px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; }
        .comments-box { margin-top: 14px; padding-top: 12px; border-top: 1px solid #eef2ef; }
        .comment-item { background: #f8faf8; padding: 8px 12px; border-radius: 6px; margin-bottom: 8px; font-size: 13px; }
        .comment-form { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
        .comment-form input[type="text"] { flex: 1; min-width: 220px; padding: 7px 10px; border: 1px solid #cbd5ce; border-radius: 6px; font-size: 13px; }
        .templates { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px; }
        .tpl-btn { background: #f1f5f2; border: 1px dashed #9cb3a3; color: #1f4e2d; padding: 4px 8px; border-radius: 5px; font-size: 11px; cursor: pointer; }
        .alert-success { background: #e3f6ea; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}">Kelola Produk</a>
            <a href="{{ route('admin.transaksi.index') }}">Kelola Transaksi</a>
            <a href="{{ route('admin.komunitas.index') }}">Komunitas</a>
            <a href="{{ route('komunitas.index') }}">Lihat Komunitas</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <h1>Moderasi & Apresiasi Komunitas</h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('admin.komunitas.index') }}" class="filter-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, deskripsi, atau nama user...">
                <select name="love">
                    <option value="">Semua Postingan</option>
                    <option value="1" {{ request('love') === '1' ? 'selected' : '' }}>Sudah Di-love Admin</option>
                    <option value="0" {{ request('love') === '0' ? 'selected' : '' }}>Belum Di-love Admin</option>
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
                @if (request('search') || request('love'))
                    <a href="{{ route('admin.komunitas.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        @forelse ($postingan as $post)
            <div class="card post-card">
                <div>
                    @if (!empty($post->gambar) && file_exists(public_path('image/komunitas/' . $post->gambar)))
                        <img src="{{ asset('image/komunitas/' . $post->gambar) }}" alt="{{ $post->judul }}" class="post-img">
                    @else
                        <div class="post-img" style="display:flex;align-items:center;justify-content:center;color:#666;font-size:12px;">Tanpa Gambar</div>
                    @endif
                </div>

                <div>
                    <h2 class="post-title">{{ $post->judul }}</h2>
                    <div class="muted">
                        Oleh: <strong>{{ $post->user->nama ?? ('User #' . $post->user_id) }}</strong>
                        @if ($post->created_at)
                            • {{ $post->created_at->format('d M Y, H:i') }}
                        @endif
                    </div>

                    <p style="margin:10px 0; font-size:14px; line-height:1.5;">{{ $post->deskripsi }}</p>

                    <div class="actions">
                        <form action="{{ route('admin.komunitas.love', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-love {{ $post->love_admin ? 'active' : '' }}">
                                ♥ {{ $post->love_admin ? 'Disukai Admin' : 'Beri Love Admin' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.komunitas.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus postingan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus Postingan</button>
                        </form>
                    </div>

                    <div class="comments-box">
                        <strong style="font-size:13px; color:#1f4e2d;">Komentar ({{ $post->komentar->count() }})</strong>

                        @foreach ($post->komentar as $komen)
                            <div class="comment-item">
                                <strong>{{ $komen->user->nama ?? $komen->user->name ?? 'Admin LokaFlora' }}</strong>
                                @if (($komen->user->role ?? '') === 'admin')
                                    <span style="background:#1f4e2d;color:#fff;font-size:10px;padding:1px 6px;border-radius:4px;margin-left:4px;">Admin</span>
                                @endif
                                <span class="muted">
                                    {{ $komen->created_at ? '• ' . $komen->created_at->format('d M Y, H:i') : '' }}
                                </span>
                                <div style="margin-top:4px;">{{ $komen->komentar }}</div>
                            </div>
                        @endforeach

                        <form action="{{ route('admin.komunitas.komentar.store', $post->id) }}" method="POST" class="comment-form">
                            @csrf
                            <input type="text" id="input-komen-{{ $post->id }}" name="komentar" placeholder="Tulis komentar apresiasi untuk tanaman atau pelanggan..." required>
                            <button type="submit" class="btn-primary">Kirim Komentar</button>
                        </form>

                        <div class="templates">
                            <button type="button"
                                    class="tpl-btn"
                                    data-post-id="{{ $post->id }}"
                                    data-teks="Tanamannya tumbuh subur dan sehat sekali, keren perawatannya!"
                                    onclick="isiTemplateDariTombol(this)">
                                + Apresiasi Tanaman
                            </button>
                            <button type="button"
                                    class="tpl-btn"
                                    data-post-id="{{ $post->id }}"
                                    data-teks="Terima kasih sudah belanja tanaman di LokaFlora, semoga makin hijau tamannya!"
                                    onclick="isiTemplateDariTombol(this)">
                                + Terima Kasih Belanja
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <p style="margin:0; font-size:13px; color:#666;">Belum ada postingan komunitas.</p>
            </div>
        @endforelse
    </div>

    <script>
        function isiTemplateDariTombol(btn) {
            const postId = btn.getAttribute('data-post-id');
            const teks = btn.getAttribute('data-teks');
            const input = document.getElementById('input-komen-' + postId);
            if (input) {
                input.value = teks;
                input.focus();
            }
        }
    </script>
</body>
</html>