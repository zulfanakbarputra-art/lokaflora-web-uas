<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun User - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        .container { max-width: 640px; margin: 24px auto; padding: 0 20px; }
        .box { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 6px; font-size: 20px; color: #1f4e2d; }
        .subtitle { margin: 0 0 18px; font-size: 13px; color: #555; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        input, select { width: 100%; padding: 9px 12px; border: 1px solid #cbd5ce; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .error { color: #c5221f; font-size: 12px; margin-top: 4px; }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn-primary { background: #1f4e2d; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-primary:hover { background: #163a21; }
        .btn-cancel { background: #eef2ef; color: #333; text-decoration: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.users.index') }}" class="brand">LokaFlora — Kelola User</a>
    </header>

    <div class="container">
        <div class="box">
            <h1>Buat Akun Baru</h1>
            <p class="subtitle">Gunakan untuk membuat akun staf/admin atau akun bantuan dengan role awal.</p>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                    @error('nama') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                @if ($hasRole)
                    <div class="field">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="user" @selected(old('role', 'user') === 'user')>user</option>
                            <option value="admin" @selected(old('role') === 'admin')>admin</option>
                        </select>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>
                @endif

                <div class="field">
                    <label for="password">Password (minimal 6 karakter)</label>
                    <input type="password" id="password" name="password" required>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Simpan Akun</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-cancel">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
