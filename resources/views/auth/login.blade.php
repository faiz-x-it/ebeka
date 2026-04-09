<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - E-BK LaPanrita</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login-custom.css') }}">
</head>
<body>
    <div class="login-container">
        <!-- Left Side: Illustration & Branding -->
        <div class="login-left">
            <h1>E-BK<br>LaPanrita</h1>
            <p>Sistem Informasi Layanan Bimbingan Konseling Berbasis Real-time. Hadir untuk mendampingi setiap langkah perkembangan siswa.</p>
            <img src="{{ asset('img/login_illust.png') }}" alt="Counseling Illustration">
        </div>

        <!-- Right Side: Login Form -->
        <div class="login-right">
            <div class="login-header">
                <h2>Silahkan Masuk</h2>
                <p>Selamat datang kembali! Gunakan akun Anda untuk melanjutkan.</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email atau NIS/NIP</label>
                    <input type="text" name="email" id="email" placeholder="Masukkan email anda" required autofocus value="{{ old('email') }}">
                </div>
                
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                </div>

                @if ($errors->any())
                    <div style="color: #c0392b; font-size: 13px; margin-bottom: 20px; font-weight: 600;">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="btn-login">MASUK KE DASHBOARD</button>
            </form>

            <!-- Sample Accounts Section -->
            <div class="sample-accounts">
                <h4>Login Akun Sampel</h4>
                <div class="sample-btn-group">
                    <button class="sample-btn" onclick="fillLogin('superadmin@ebk.test', 'password123')">
                        <i class="fas fa-user-shield"></i> Superadmin
                    </button>
                    <button class="sample-btn" onclick="fillLogin('admin@ebk.test', 'password123')">
                        <i class="fas fa-user-cog"></i> Admin
                    </button>
                    <button class="sample-btn" onclick="fillLogin('hendra@ebk.test', 'password123')">
                        <i class="fas fa-chalkboard-teacher"></i> Guru BK
                    </button>
                    <button class="sample-btn" onclick="fillLogin('rafi@ebk.test', 'password123')">
                        <i class="fas fa-user-graduate"></i> Siswa
                    </button>
                </div>
            </div>

            <p style="margin-top: 30px; text-align: center; color: #888; font-size: 13px;">
                Tahun Pelajaran 2025/2026 · <a href="#" style="color: var(--primary); font-weight: 700; text-decoration: none;">Hubungi Admin</a>
            </p>
        </div>
    </div>

    <script>
        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            
            // Add a small visual feedback
            const btn = event.currentTarget;
            const originalText = btn.innerHTML;
            btn.style.background = '#0d7c66';
            btn.style.color = 'white';
            
            setTimeout(() => {
                btn.style.background = '';
                btn.style.color = '';
            }, 500);
        }
    </script>
</body>
</html>