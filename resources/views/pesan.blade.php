<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan {{ $produk->nama_produk }} - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 14px; }
        nav a, nav button { color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.35); padding: 6px 12px; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 13px; }
        nav a:hover, nav button:hover { background: rgba(255,255,255,0.14); }
        .container { max-width: 920px; margin: 28px auto; padding: 0 20px; }
        .order-card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 24px; align-items: start; }
        .prod-img { width: 100%; max-height: 260px; object-fit: cover; border-radius: 8px; background: #eef3ef; margin-bottom: 12px; }
        .prod-placeholder { width: 100%; height: 220px; border-radius: 8px; background: #eef3ef; color: #5b6d60; font-size: 13px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 12px; box-sizing: border-box; margin-bottom: 12px; }
        .badge { display: inline-block; background: #e6f0e8; color: #1b4328; font-size: 11px; font-weight: bold; padding: 4px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 8px; }
        h1 { margin: 0 0 8px; font-size: 21px; color: #1f4e2d; }
        .price { font-size: 18px; font-weight: bold; color: #2b6e3f; margin-bottom: 10px; }
        .desc { font-size: 13px; color: #555; line-height: 1.5; margin: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #1f4e2d; margin-bottom: 5px; }
        input[type="text"], input[type="number"], select, textarea { width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: Arial, sans-serif; }
        textarea { min-height: 75px; resize: vertical; }
        .total-preview { background: #f2f7f3; padding: 10px 12px; border-radius: 6px; font-size: 14px; margin-bottom: 14px; color: #1f4e2d; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f5c6cb; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-buy { background: #2b6e3f; color: #fff; padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: bold; border: none; cursor: pointer; }
        .btn-buy:hover { background: #225832; }
        .btn-back { background: #eef3ef; color: #1f4e2d; text-decoration: none; padding: 9px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; }
        .btn-back:hover { background: #dce7de; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">LokaFlora</a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('transaksi.index') }}">Transaksi Kamu</a>
            <a href="{{ route('profil.user') }}">Profil Kamu</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <div class="container">
        <div class="order-card">
            <div>
                @php
                    $imgPath = 'image/produk/' . $produk->gambar;
                    $authUser = auth()->user();
                    $initialQty = max(1, (int) old('jumlah', 1));
                    $initialTotal = (int) $produk->harga * $initialQty;
                @endphp

                @if (!empty($produk->gambar) && file_exists(public_path($imgPath)))
                    <img src="{{ asset($imgPath) }}" alt="{{ $produk->nama_produk }}" class="prod-img">
                @else
                    <div class="prod-placeholder">Tanpa Foto ({{ $produk->gambar }})</div>
                @endif

                <span class="badge">{{ str_replace('_', ' ', $produk->kategori) }}</span>
                <h1>{{ $produk->nama_produk }}</h1>
                <div class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                <p class="desc">{{ $produk->deskripsi }}</p>
            </div>

            <div>
                <h1>Form Pemesanan</h1>

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('transaksi.store', $produk->id) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama_pembeli">Nama Pembeli</label>
                        <input type="text" id="nama_pembeli" name="nama_pembeli" value="{{ old('nama_pembeli', $authUser->nama) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="no_telp">No. Telepon</label>
                        <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $authUser->telp) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat_kirim">Alamat Pengiriman</label>
                        <textarea id="alamat_kirim" name="alamat_kirim" required>{{ old('alamat_kirim', $authUser->alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="{{ $initialQty }}" required>
                    </div>

                    <div class="form-group">
                        <label for="metode_bayar">Metode Pembayaran</label>
                        <select id="metode_bayar" name="metode_bayar" required>
                            <option value="" @selected(old('metode_bayar') === null)>-- Pilih Metode Pembayaran --</option>
                            <option value="Transfer Bank" @selected(old('metode_bayar') === 'Transfer Bank')>Transfer Bank</option>
                            <option value="COD" @selected(old('metode_bayar') === 'COD')>COD (Bayar di Tempat)</option>
                            <option value="E-Wallet" @selected(old('metode_bayar') === 'E-Wallet')>E-Wallet</option>
                        </select>
                    </div>

                    <div class="total-preview">
                        Estimasi Total: <strong id="total-display" data-harga="{{ (int) $produk->harga }}">Rp {{ number_format($initialTotal, 0, ',', '.') }}</strong>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-buy">Buat Pesanan</button>
                        <a href="{{ route('home') }}" class="btn-back">Kembali Ke Beranda</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const qtyInput = document.getElementById('jumlah');
            const totalDisplay = document.getElementById('total-display');
            const hargaSatuan = parseInt(totalDisplay.dataset.harga, 10) || 0;

            function formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function updateTotal() {
                const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
                totalDisplay.textContent = formatRupiah(hargaSatuan * qty);
            }

            qtyInput.addEventListener('input', updateTotal);
            qtyInput.addEventListener('change', updateTotal);
        })();
    </script>
</body>
</html>