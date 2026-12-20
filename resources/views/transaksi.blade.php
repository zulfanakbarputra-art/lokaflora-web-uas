<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 980px; margin: 24px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 16px; font-size: 20px; color: #1f4e2d; }
        .alert-success { background: #e6f4ea; color: #1b5e20; border: 1px solid #a5d6a7; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5ebe6; text-align: left; vertical-align: top; }
        th { background: #eef4ef; color: #1f4e2d; font-weight: bold; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: bold; background: #e6f0e8; color: #1b4328; }
        .empty { text-align: center; padding: 28px 12px; color: #555; }
        .btn-link { display: inline-block; margin-top: 10px; background: #2b6e3f; color: #fff; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; }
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
        <div class="card">
            <h1>Riwayat Transaksi Kamu</h1>

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($transaksi->isEmpty())
                <div class="empty">
                    <p>Belum ada transaksi yang tercatat pada akun Anda.</p>
                    <a href="{{ route('home') }}" class="btn-link">Lihat Produk</a>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Metode Bayar</th>
                                <th>Status</th>
                                <th>Alamat Kirim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $item)
                                <tr>
                                    <td><strong>{{ $item->kode_transaksi }}</strong></td>
                                    <td>{{ $item->produk->nama_produk ?? 'Produk #' . $item->produk_id }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->metode_bayar }}</td>
                                    <td><span class="badge">{{ strtoupper($item->status_transaksi) }}</span></td>
                                    <td>{{ $item->alamat_kirim }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</body>
</html>