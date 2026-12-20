<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LokaFlora</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 24px; border-radius: 8px; width: 100%; max-width: 380px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1f4e2d; }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; color: #333; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 9px 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .captcha-box { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .captcha-code { background: #e6f0e8; color: #1b4328; font-weight: bold; letter-spacing: 4px; padding: 8px 14px; border-radius: 6px; font-size: 16px; user-select: none; }
        button { width: 100%; padding: 10px; background: #2b6e3f; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; }
        button:hover { background: #225832; }
        .error { background: #fde8e8; color: #9b1c1c; padding: 10px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .footer-link { margin-top: 14px; text-align: center; font-size: 13px; }
        .footer-link a { color: #2b6e3f; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Masuk Akun</h2>

        @if ($errors->any())
            <div class="error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="captcha">Captcha</label>
                <div class="captcha-box">
                    <span class="captcha-code">{{ $captcha }}</span>
                </div>
                <input type="text" id="captcha" name="captcha" placeholder="Ketik kode captcha di atas" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="footer-link">
            Belum punya akun? <a href="{{ url('/register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>