<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - Admin LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1220px; margin: 24px auto; padding: 0 20px; }
        h1 { margin: 0 0 18px; font-size: 22px; color: #1f4e2d; }
        .card { background: #fff; border-radius: 10px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 18px; }
        .filter-form { display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-form input, .filter-form select { padding: 8px 10px; border: 1px solid #cbd5ce; border-radius: 6px; font-size: 13px; }
        .btn-secondary { background: #eef3ef; color: #1f4e2d; border: 1px solid #c9d6cc; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eef2ef; vertical-align: top; }
        th { background: #f8faf8; color: #1f4e2d; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; }
        .st-pending { background: #fef3c7; color: #92400e; }
        .st-diproses { background: #dbeafe; color: #1e40af; }
        .st-selesai { background: #e3f6ea; color: #166534; }
        .st-batal { background: #fee2e2; color: #991b1b; }
        .status-form { display: flex; gap: 6px; align-items: center; }
        .status-form select { padding: 5px 8px; border: 1px solid #cbd5ce; border-radius: 5px; font-size: 12px; }
        .btn-save { background: #1f4e2d; color: #fff; border: none; padding: 6px 10px; border-radius: 5px; font-size: 12px; cursor: pointer; }
        .alert-success { background: #e3f6ea; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .muted { color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">LokaFlora — Admin</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}">Kelola Produk</a>
            <a href="{{ route('admin.transaksi.index') }}">Kelola Transaksi</a>
            <a href="{{ route('home') }}">Lihat Toko</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <h1>Kelola Transaksi Pelanggan</h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="filter-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, pembeli, telp, produk...">
                <select name="status">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.transaksi.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        <div class="card">
            @if ($transaksis->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pembeli & Pengiriman</th>
                            <th>Produk</th>
                            <th>Total & Bayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $trx)
                            <tr>
                                <td><strong>{{ $trx->kode_transaksi }}</strong></td>
                                <td>
                                    <strong>{{ $trx->nama_pembeli }}</strong><br>
                                    <span class="muted">{{ $trx->no_telp }}</span><br>
                                    <span class="muted">{{ $trx->alamat_kirim }}</span>
                                </td>
                                <td>
                                    {{ $trx->produk->nama_produk ?? ('Produk #' . $trx->produk_id) }}<br>
                                    <span class="muted">Jumlah: {{ $trx->jumlah }}</span>
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong><br>
                                    <span class="muted">{{ $trx->metode_bayar }}</span>
                                </td>
                                <td>
                                    <span class="badge st-{{ $trx->status_transaksi }}">
                                        {{ $statuses[$trx->status_transaksi] ?? $trx->status_transaksi }}
                                    </span>
                                </td>
                                <td>
                                    {{ $trx->tanggal_transaksi ? $trx->tanggal_transaksi->format('d M Y, H:i') : '-' }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.transaksi.updateStatus', $trx->id) }}" method="POST" class="status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_transaksi">
                                            @foreach ($statuses as $key => $label)
                                                <option value="{{ $key }}" {{ $trx->status_transaksi === $key ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-save">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="margin:0; font-size:13px; color:#666;">Belum ada data transaksi.</p>
            @endif
        </div>
    </div>
</body>
</html>