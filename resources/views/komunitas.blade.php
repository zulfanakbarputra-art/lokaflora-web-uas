<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1040px; margin: 24px auto; padding: 0 20px; }
        .box { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 22px; }
        h1 { margin: 0 0 6px; font-size: 22px; color: #1f4e2d; }
        .subtitle { margin: 0 0 16px; font-size: 13px; color: #555; }
        .alert-success { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #1f4e2d; margin-bottom: 5px; }
        input[type="text"], input[type="file"], textarea { width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: Arial, sans-serif; background: #fff; }
        textarea { min-height: 75px; resize: vertical; }
        .btn-primary { background: #2b6e3f; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary:hover { background: #225832; }
        .feed-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 18px; }
        .post-card { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between; }
        .post-img { width: 100%; height: 210px; object-fit: cover; background: #eef3ef; display: block; }
        .post-placeholder { width: 100%; height: 210px; background: #eef3ef; color: #5b6d60; font-size: 13px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 12px; box-sizing: border-box; }
        .post-body { padding: 16px; display: flex; flex-direction: column; flex: 1; justify-content: space-between; }
        .post-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap; }
        .author { font-size: 12px; font-weight: bold; color: #1f4e2d; }
        .date { font-size: 11px; color: #777; }
        .badge-love { display: inline-block; background: #fde8ef; color: #ad1457; border: 1px solid #f8bbd0; font-size: 11px; font-weight: bold; padding: 3px 8px; border-radius: 999px; margin-bottom: 8px; }
        .post-title { font-size: 16px; font-weight: bold; color: #1f4e2d; margin: 0 0 6px; }
        .post-desc { font-size: 13px; color: #444; line-height: 1.5; margin: 0 0 12px; white-space: pre-line; }
        .admin-comments { margin-top: 8px; margin-bottom: 12px; padding-top: 10px; border-top: 1px dashed #dce5de; }
        .admin-comments-title { font-size: 12px; font-weight: bold; color: #1f4e2d; margin-bottom: 6px; }
        .admin-comment-item { background: #f4f8f5; border-left: 3px solid #2b6e3f; padding: 7px 10px; border-radius: 6px; margin-bottom: 6px; font-size: 12px; }
        .admin-comment-meta { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 3px; }
        .admin-tag { background: #1f4e2d; color: #fff; font-size: 10px; font-weight: bold; padding: 1px 6px; border-radius: 4px; }
        .admin-comment-text { color: #333; line-height: 1.4; white-space: pre-line; }
        .admin-comment-empty { font-size: 12px; color: #777; margin: 0; }
        .post-actions { display: flex; gap: 8px; align-items: center; border-top: 1px solid #eef2ef; padding-top: 10px; }
        .btn-edit { background: #eef3ef; color: #1f4e2d; text-decoration: none; padding: 6px 11px; border-radius: 5px; font-size: 12px; font-weight: bold; }
        .btn-edit:hover { background: #dce7de; }
        .btn-delete { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; padding: 6px 11px; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; }
        .btn-delete:hover { background: #f9d6d2; }
        .empty { background: #fff; padding: 32px; text-align: center; border-radius: 10px; color: #666; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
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

        <div class="box">
            <h1>Komunitas Pecinta Tanaman</h1>
            <p class="subtitle">Bagikan foto perkembangan tanaman hiasmu, tips perawatan, atau hasil panen bersama pengguna lain.</p>

            @if (auth()->check())
                <form action="{{ route('komunitas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="judul">Judul Postingan</label>
                            <input type="text" id="judul" name="judul" maxlength="150" value="{{ old('judul') }}" placeholder="Contoh: Monstera varigata umur 6 bulan" required>
                        </div>
                        <div class="form-group">
                            <label for="gambar">Foto Tanaman (JPG/PNG/WEBP, maks 2MB)</label>
                            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Cerita / Catatan Perawatan</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Tulis cerita atau tips merawat tanamanmu..." required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary">Bagikan Postingan</button>
                </form>
            @else
                <p style="margin: 0; font-size: 13px; color: #444;">
                    Ingin ikut membagikan foto tanamanmu? Silakan <a href="{{ route('login') }}" style="color: #2b6e3f; font-weight: bold;">Login</a> terlebih dahulu.
                </p>
            @endif
        </div>

        @if ($posts->count() > 0)
            <div class="feed-grid">
                @foreach ($posts as $post)
                    <div class="post-card">
                        @php
                            $imgPath = 'image/komunitas/' . $post->gambar;
                        @endphp

                        @if (!empty($post->gambar) && file_exists(public_path($imgPath)))
                            <img src="{{ asset($imgPath) }}" alt="{{ $post->judul }}" class="post-img">
                        @else
                            <div class="post-placeholder">Foto tidak tersedia ({{ $post->gambar }})</div>
                        @endif

                        <div class="post-body">
                            <div>
                                <div class="post-top">
                                    <span class="author">{{ $post->user->nama ?? 'Pengguna' }}</span>
                                    <span class="date">{{ $post->created_at ? $post->created_at->format('d M Y, H:i') : '' }}</span>
                                </div>

                                @if ($post->love_admin)
                                    <span class="badge-love">&#10084; Disukai Admin</span>
                                @endif

                                <h3 class="post-title">{{ $post->judul }}</h3>
                                <p class="post-desc">{{ $post->deskripsi }}</p>

                                <div class="admin-comments">
                                    <div class="admin-comments-title">Komentar Admin ({{ $post->komentar->count() }})</div>
                                    @forelse ($post->komentar as $komen)
                                        <div class="admin-comment-item">
                                            <div class="admin-comment-meta">
                                                <strong>{{ $komen->user->nama ?? $komen->user->name ?? 'Admin LokaFlora' }}</strong>
                                                @if (($komen->user->role ?? '') === 'admin')
                                                    <span class="admin-tag">Admin</span>
                                                @endif
                                                <span class="date">{{ $komen->created_at ? $komen->created_at->format('d M Y, H:i') : '' }}</span>
                                            </div>
                                            <div class="admin-comment-text">{{ $komen->komentar }}</div>
                                        </div>
                                    @empty
                                        <p class="admin-comment-empty">Belum ada komentar dari admin.</p>
                                    @endforelse
                                </div>
                            </div>

                            @if (auth()->check() && auth()->id() === $post->user_id)
                                <div class="post-actions">
                                    <a href="{{ route('komunitas.edit', $post->id) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('komunitas.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus postingan ini?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">Belum ada postingan di komunitas. Jadilah yang pertama membagikan foto tanamanmu!</div>
        @endif
    </div>
</body>
</html>