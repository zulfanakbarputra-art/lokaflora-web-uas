<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artikel->judul }} - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 820px; margin: 28px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 12px; padding: 28px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .meta { font-size: 13px; color: #666; margin-bottom: 10px; }
        h1 { margin: 0 0 18px; font-size: 26px; color: #1f4e2d; line-height: 1.3; }
        .cover { width: 100%; max-height: 480px; object-fit: contain; background: #eef4ef; padding: 16px; box-sizing: border-box; border-radius: 10px; margin-bottom: 20px; display: block; }
        .content { font-size: 15px; line-height: 1.75; color: #2b2b2b; white-space: pre-line; }
        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; padding-top: 18px; border-top: 1px solid #e5ece7; }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 7px; font-size: 13px; font-weight: bold; text-decoration: none; cursor: pointer; border: none; }
        .btn-primary { background: #1f4e2d; color: #fff; }
        .btn-outline { background: #eef5f0; color: #1f4e2d; border: 1px solid #b8d0c0; }
        @media print {
            header, .toolbar { display: none; }
            body { background: #fff; }
            .card { box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('artikel.index') }}">Semua Artikel</a>
            <a href="{{ route('home') }}">Beranda</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.artikel.index') }}">Kelola Artikel</a>
                @endif
            @endauth
        </nav>
    </header>

    <div class="container">
        <article class="card">
            <div class="meta">
                Dipublikasikan {{ optional($artikel->created_at)->format('d M Y') ?? '-' }}
                @if (!empty($artikel->admin?->nama))
                    &bull; Oleh {{ $artikel->admin->nama }}
                @endif
                &bull; {{ (int) ($artikel->total_download ?? 0) }}x diunduh
            </div>

            <h1>{{ $artikel->judul }}</h1>

            @php
                $gambarFile = $artikel->gambar ?? '';
                $adaGambar = $gambarFile !== '' && file_exists(public_path('image/artikel/' . $gambarFile));
            @endphp

            @if ($adaGambar)
                <img src="{{ asset('image/artikel/' . $gambarFile) }}" alt="{{ $artikel->judul }}" class="cover">
            @endif

            <div class="content">{{ strip_tags($artikel->konten) }}</div>

            <div class="toolbar">
                <a href="{{ route('artikel.download', ['id' => $artikel->id, 'format' => 'txt']) }}" class="btn btn-primary">Unduh (.TXT)</a>
                <a href="{{ route('artikel.download', ['id' => $artikel->id, 'format' => 'md']) }}" class="btn btn-outline">Unduh (.MD)</a>
                <button type="button" class="btn btn-outline" onclick="window.print()">Cetak / Simpan PDF</button>
                <a href="{{ route('artikel.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </article>
    </div>
</body>
</html>
