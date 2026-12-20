<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1060px; margin: 28px auto; padding: 0 20px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 24px; color: #1f4e2d; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.06); display: flex; flex-direction: column; }
        .thumb { width: 100%; height: 180px; object-fit: cover; background: #e8efe9; display: block; }
        .thumb-empty { width: 100%; height: 180px; background: #e8efe9; color: #1f4e2d; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; }
        .card-body { padding: 16px; display: flex; flex-direction: column; flex: 1; }
        .meta { font-size: 12px; color: #666; margin-bottom: 8px; }
        .title { margin: 0 0 8px; font-size: 18px; color: #1f4e2d; }
        .title a { color: inherit; text-decoration: none; }
        .title a:hover { text-decoration: underline; }
        .excerpt { font-size: 14px; color: #444; line-height: 1.5; margin: 0 0 16px; flex: 1; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 8px 12px; border-radius: 7px; font-size: 13px; font-weight: bold; text-decoration: none; }
        .btn-primary { background: #1f4e2d; color: #fff; }
        .btn-outline { background: #eef5f0; color: #1f4e2d; border: 1px solid #b8d0c0; }
        .empty { background: #fff; padding: 32px; border-radius: 12px; text-align: center; color: #555; }
        .pagination-wrap { margin-top: 24px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('gallery') }}">Galeri</a>
            <a href="{{ route('komunitas.index') }}">Komunitas</a>
            <a href="{{ route('artikel.index') }}">Artikel</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a href="{{ route('profil.user') }}">Profil</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </header>

    <div class="container">
        <div class="page-head">
            <h1>Artikel &amp; Panduan</h1>
        </div>

        @if ($artikels->isEmpty())
            <div class="empty">Belum ada artikel yang dipublikasikan.</div>
        @else
            <div class="grid">
                @foreach ($artikels as $artikel)
                    @php
                        $gambarFile = $artikel->gambar ?? '';
                        $adaGambar = $gambarFile !== '' && file_exists(public_path('image/artikel/' . $gambarFile));
                        $ringkasan = \Illuminate\Support\Str::limit(trim(strip_tags($artikel->konten)), 130);
                    @endphp
                    <article class="card">
                        @if ($adaGambar)
                            <img src="{{ asset('image/artikel/' . $gambarFile) }}" alt="{{ $artikel->judul }}" class="thumb">
                        @else
                            <div class="thumb-empty">LokaFlora Artikel</div>
                        @endif

                        <div class="card-body">
                            <div class="meta">
                                {{ optional($artikel->created_at)->format('d M Y') ?? '-' }}
                                &bull; {{ (int) ($artikel->total_download ?? 0) }}x diunduh
                            </div>
                            <h2 class="title">
                                <a href="{{ route('artikel.show', $artikel->id) }}">{{ $artikel->judul }}</a>
                            </h2>
                            <p class="excerpt">{{ $ringkasan }}</p>
                            <div class="actions">
                                <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-primary">Baca</a>
                                <a href="{{ route('artikel.download', ['id' => $artikel->id, 'format' => 'txt']) }}" class="btn btn-outline">Unduh .TXT</a>
                                <a href="{{ route('artikel.download', ['id' => $artikel->id, 'format' => 'md']) }}" class="btn btn-outline">.MD</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination-wrap">
                {{ $artikels->links() }}
            </div>
        @endif
    </div>
</body>
</html>
