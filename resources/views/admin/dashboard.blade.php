<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 1080px; margin: 24px auto; padding: 0 20px; }
        h1 { margin: 0 0 6px; font-size: 22px; color: #1f4e2d; }
        .subtitle { margin: 0 0 20px; font-size: 13px; color: #555; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 10px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .stat-label { font-size: 12px; color: #666; text-transform: uppercase; margin-bottom: 6px; }
        .stat-value { font-size: 26px; font-weight: bold; color: #1f4e2d; }
        .box { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .box + .box { margin-top: 20px; }
        .box h2 { margin: 0 0 14px; font-size: 17px; color: #1f4e2d; }
        .box-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px; }
        .box-header h2 { margin: 0; }
        .charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .btn-print { background: #1f4e2d; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-print:hover { background: #163a21; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eef2ef; }
        th { color: #1f4e2d; background: #f8faf8; }
        .badge-love { display: inline-block; background: #fde8ef; color: #ad1457; font-size: 11px; font-weight: bold; padding: 2px 8px; border-radius: 999px; }
        .badge-no { display: inline-block; background: #eef2ef; color: #666; font-size: 11px; padding: 2px 8px; border-radius: 999px; }
        .report-summary { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; font-size: 13px; color: #444; }
        @media print {
            header, .btn-print { display: none; }
            body { background: #fff; }
            .stat-card, .box { box-shadow: none; border: 1px solid #ddd; }
        }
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
            <a href="{{ route('admin.users.index') }}">Kelola User</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    @php
        $jmlProduk = (int) ($totalProduk ?? ($stats['total_produk'] ?? 0));
        $jmlUser = (int) ($totalPengguna ?? ($stats['total_user'] ?? 0));
        $jmlKomunitas = (int) ($totalKomunitas ?? ($stats['total_komunitas'] ?? 0));
        $jmlTransaksi = (int) ($totalTransaksi ?? ($stats['total_transaksi'] ?? 0));
        $jmlArtikel = (int) ($totalArtikel ?? 0);
        $pendapatan = (int) ($totalPendapatan ?? 0);

        $posts = $recentPosts ?? collect();

        $kategoriRaw = $produkPerKategori ?? [];
        if ($kategoriRaw instanceof \Illuminate\Support\Collection) {
            $kategoriRaw = $kategoriRaw->toArray();
        }

        $statusRaw = $transaksiPerStatus ?? [];
        if ($statusRaw instanceof \Illuminate\Support\Collection) {
            $statusRaw = $statusRaw->toArray();
        }

        $statusOrder = ['pending', 'diproses', 'selesai', 'batal'];
        $statusLabels = [];
        $statusValues = [];
        foreach ($statusOrder as $st) {
            $statusLabels[] = ucfirst($st);
            $statusValues[] = (int) ($statusRaw[$st] ?? 0);
        }

        $rekapModul = $laporanModul ?? [
            ['modul' => 'Produk', 'jumlah' => $jmlProduk, 'keterangan' => 'Katalog tanaman, pot, pupuk, media'],
            ['modul' => 'Pengguna', 'jumlah' => $jmlUser, 'keterangan' => 'Akun terdaftar di sistem'],
            ['modul' => 'Komunitas', 'jumlah' => $jmlKomunitas, 'keterangan' => 'Postingan & diskusi pengguna'],
            ['modul' => 'Transaksi', 'jumlah' => $jmlTransaksi, 'keterangan' => 'Total pesanan masuk'],
            ['modul' => 'Artikel', 'jumlah' => $jmlArtikel, 'keterangan' => 'Panduan perawatan tanaman'],
        ];

        $chartPayload = [
            'modulLabels' => ['Produk', 'Pengguna', 'Komunitas', 'Transaksi', 'Artikel'],
            'modulValues' => [$jmlProduk, $jmlUser, $jmlKomunitas, $jmlTransaksi, $jmlArtikel],
            'kategoriLabels' => !empty($kategoriRaw) ? array_keys($kategoriRaw) : ['Belum ada data'],
            'kategoriValues' => !empty($kategoriRaw) ? array_values($kategoriRaw) : [1],
            'statusLabels' => $statusLabels,
            'statusValues' => $statusValues,
        ];
    @endphp

    <div class="container">
        <h1>Dashboard Admin</h1>
        <p class="subtitle">Selamat datang, {{ auth()->user()->nama ?? 'Admin' }}.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ $jmlProduk }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $jmlUser }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Postingan Komunitas</div>
                <div class="stat-value">{{ $jmlKomunitas }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $jmlTransaksi }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pendapatan (Non-Batal)</div>
                <div class="stat-value" style="font-size: 20px;">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="box">
            <h2>Postingan Komunitas Terbaru</h2>
            @if ($posts->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Status Admin</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>{{ $post->judul }}</td>
                                <td>{{ $post->user->nama ?? 'Pengguna' }}</td>
                                <td>
                                    @if ($post->love_admin)
                                        <span class="badge-love">Disukai Admin</span>
                                    @else
                                        <span class="badge-no">Belum</span>
                                    @endif
                                </td>
                                <td>{{ $post->created_at ? $post->created_at->format('d M Y, H:i') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="margin: 0; font-size: 13px; color: #666;">Belum ada postingan komunitas.</p>
            @endif
        </div>

        <div class="box">
            <h2>Grafik Ringkasan Data, Kategori &amp; Status Transaksi</h2>
            <div class="charts-grid">
                <div>
                    <canvas id="chartModul" height="180"></canvas>
                </div>
                <div>
                    <canvas id="chartKategori" height="180"></canvas>
                </div>
                <div>
                    <canvas id="chartStatusTransaksi" height="180"></canvas>
                </div>
            </div>
        </div>

        <div class="box">
            <div class="box-header">
                <h2>Laporan Ringkas Website</h2>
                <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
            </div>
            <div class="report-summary">
                <span>Pendapatan bersih (tanpa status batal): <strong>Rp {{ number_format($pendapatan, 0, ',', '.') }}</strong></span>
                <span>
                    Status transaksi:
                    <strong>Pending {{ $statusValues[0] }}</strong> ·
                    <strong>Diproses {{ $statusValues[1] }}</strong> ·
                    <strong>Selesai {{ $statusValues[2] }}</strong> ·
                    <strong>Batal {{ $statusValues[3] }}</strong>
                </span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Modul</th>
                        <th>Jumlah Data</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekapModul as $row)
                        <tr>
                            <td>{{ $row['modul'] }}</td>
                            <td><strong>{{ $row['jumlah'] }}</strong></td>
                            <td>{{ $row['keterangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script id="dashboard-chart-data" type="application/json">{!! json_encode($chartPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const payloadEl = document.getElementById('dashboard-chart-data');
            const payload = payloadEl ? JSON.parse(payloadEl.textContent) : null;
            if (!payload || typeof Chart === 'undefined') {
                return;
            }

            new Chart(document.getElementById('chartModul'), {
                type: 'bar',
                data: {
                    labels: payload.modulLabels,
                    datasets: [{
                        label: 'Jumlah Record',
                        data: payload.modulValues,
                        backgroundColor: '#2d6a4f',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });

            new Chart(document.getElementById('chartKategori'), {
                type: 'doughnut',
                data: {
                    labels: payload.kategoriLabels,
                    datasets: [{
                        data: payload.kategoriValues,
                        backgroundColor: ['#1f4e2d', '#40916c', '#74c69d', '#b7e4c7']
                    }]
                },
                options: { responsive: true }
            });

            new Chart(document.getElementById('chartStatusTransaksi'), {
                type: 'bar',
                data: {
                    labels: payload.statusLabels,
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: payload.statusValues,
                        backgroundColor: ['#e9c46a', '#2a9d8f', '#1f4e2d', '#c1121f'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        })();
    </script>
</body>
</html>
