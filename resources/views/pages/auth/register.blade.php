<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - E-BK </title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login-custom.css') }}">

</head>

<body>
    <div class="login-container">
        <div class="login-left">
            <h1>Daftar<br>Akun Baru</h1>
            <p>Bergabunglah dengan komunitas E-BK untuk mendapatkan akses ke layanan bimbingan konseling terbaik.</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h2>Buat Akun</h2>
                <p>Silahkan isi data diri Anda untuk mendaftar ke sistem.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        autocomplete="name" placeholder="Nama Lengkap">
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        autocomplete="username" placeholder="email@example.com">
                </div>

                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required autocomplete="new-password"
                            placeholder="••••••••">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="password_confirmation">Konfirmasi</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            autocomplete="new-password" placeholder="••••••••">
                    </div>
                </div>

                @if ($errors->any())
                    <div style="color: #c0392b; font-size: 13px; margin-bottom: 20px; font-weight: 600;">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="btn-login">DAFTAR SEKARANG</button>

                <div class="auth-footer-text">
                    Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                </div>
            </form>

            <p class="auth-footer-text" style="margin-top: 40px; border-top: 1px dashed #eee; pt: 20px;">
                Tahun Pelajaran 2025/2026 · <a href="#">Syarat & Ketentuan</a>
            </p>
        </div>
    </div>
    @fluxScripts
</body>

</html>