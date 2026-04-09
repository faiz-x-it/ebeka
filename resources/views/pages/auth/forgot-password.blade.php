<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - E-BK </title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login-custom.css') }}">

</head>

<body>
    <div class="login-container">
        <div class="login-left">
            <h1>Lupa<br>Password?</h1>
            <p>Jangan khawatir, itu terjadi pada siapa saja. Beritahu kami alamat email Anda dan kami akan mengirimkan
                tautan reset password.</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h2>Pemulihan Sandi</h2>
                <p>Silahkan masukkan email Anda yang terdaftar untuk menerima tautan bantuan.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        placeholder="email@example.com">
                </div>

                @if ($errors->any())
                    <div style="color: #c0392b; font-size: 13px; margin-bottom: 20px; font-weight: 600;">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="btn-login">KIRIM TAUTAN RESET</button>

                <div class="auth-footer-text">
                    Kembali ke <a href="{{ route('login') }}">Halaman Login</a>
                </div>
            </form>

            <p class="auth-footer-text" style="margin-top: 40px; border-top: 1px dashed #eee; pt: 20px;">
                Tahun Pelajaran 2025/2026 · <a href="#">Bantuan Admin</a>
            </p>
        </div>
    </div>
    @fluxScripts
</body>

</html>