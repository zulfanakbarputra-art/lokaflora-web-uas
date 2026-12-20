<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akses User - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #222; }
        header { background: #1f4e2d; color: #fff; padding: 14px 24px; }
        .brand { font-size: 18px; font-weight: bold; color: #fff; text-decoration: none; }
        .container { max-width: 600px; margin: 24px auto; padding: 0 20px; }
        .box { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 6px; font-size: 20px; color: #1f4e2d; }
        .meta { font-size: 13px; color: #555; margin-bottom: 18px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        select, input { width: 100%; padding: 9px 12px; border: 1px solid #cbd5ce; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .error { color: #c5221f; font-size: 12px; margin-top: 4px; }
        .alert-error { background: #fce8e6; color: #c5221f; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn-primary { background: #1f4e2d; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-cancel { background: #eef2ef; color: #333; text-decoration: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('admin.users.index') }}" class="brand">LokaFlora — Kelola User</a>
    </header>

    <div class="container">
        <div class="box">
            <h1>Kelola Akses: {{ $user->nama }}</h1>
            <div class="meta">Email: {{ $user->email }} (identitas profil dikelola mandiri oleh user)</div>

            @if (session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($hasRole)
                    <div class="field">
                        <label for="role">Role Akun</label>
                        <select id="role" name="role" required>
                            <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>user</option>
                            <option value="admin" @selected(old('role', $user->role ?? 'user') === 'admin')>admin</option>
                        </select>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>
                @endif

                <div class="field">
                    <label for="password">Reset Password (opsional)</label>
                    <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak direset">
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-cancel">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
