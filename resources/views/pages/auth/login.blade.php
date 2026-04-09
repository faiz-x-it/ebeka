<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - E-BK </title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login-custom.css') }}">

</head>

<body>
    <div class="login-container">
        <div class="login-left">
            <h1>E-BK<br></h1>
            <p>Sistem Informasi Layanan Bimbingan Konseling Berbasis Real-time. Mendampingi setiap langkah perkembangan
                siswa.</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h2>Silahkan Masuk</h2>
                <p>Selamat datang kembali! Masuk ke akun Anda untuk melanjutkan.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username" placeholder="email@example.com">
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                style="font-size: 12px; color: var(--primary); text-decoration: none; font-weight: 600;">Lupa
                                password?</a>
                        @endif
                    </div>
                    <input type="password" name="password" id="password" required autocomplete="current-password"
                        placeholder="••••••••">
                </div>

                <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="remember" id="remember" style="width: auto;">
                    <label for="remember" style="margin-bottom: 0; font-size: 13px; color: #666; cursor: pointer;">Ingat
                        saya</label>
                </div>

                @if ($errors->any())
                    <div style="color: #c0392b; font-size: 13px; margin-bottom: 20px; font-weight: 600;">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="btn-login">LOGIN KE SISTEM</button>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-secondary-auth">DAFTAR AKUN BARU</a>
                @endif
            </form>

            <div class="sample-accounts">
                <h4>Login Akun Sampel</h4>
                <div class="sample-btn-group">
                    <button type="button" class="sample-btn"
                        onclick="fillLogin('superadmin@ebk.test', 'password123')">Superadmin</button>
                    <button type="button" class="sample-btn"
                        onclick="fillLogin('admin@ebk.test', 'password123')">Admin</button>
                    <button type="button" class="sample-btn" onclick="fillLogin('hendra@ebk.test', 'password123')">Guru
                        BK</button>
                    <button type="button" class="sample-btn"
                        onclick="fillLogin('rafi@ebk.test', 'password123')">Siswa</button>
                </div>
            </div>

            <p class="auth-footer-text">
                Tahun Pelajaran 2025/2026 · <a href="#">Bantuan Admin</a>
            </p>
        </div>
    </div>

    <script>
        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            const btn = event.currentTarget;
            btn.style.background = '#0d7c66';
            btn.style.color = 'white';
            setTimeout(() => { btn.style.background = ''; btn.style.color = ''; }, 500);
        }
    </script>
    @fluxScripts
</body>

</html>