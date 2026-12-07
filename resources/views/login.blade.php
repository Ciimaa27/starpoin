<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#30318B">
    <title>Login | StarPoin</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="login-container">
        <!-- Branding Panel -->
        <section class="brand-panel">
            <div class="brand-top">
                <div class="brand-icon">★</div>
                <div class="brand-name">Star<span>Poin.</span></div>
            </div>

            <div class="brand-content">
                <div class="school-logo-wrapper">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SMPIT Nurul Fikri" class="school-logo">
                </div>

                <div class="brand-label">Sistem Poin Siswa</div>
                <h1 class="brand-title">Menanamkan Kebaikan,<br><span>Mewujudkan Keunggulan.</span></h1>
                <p class="brand-description">
                    Bangun kebiasaan baik, raih prestasi, dan jadilah versi terbaik dari dirimu melalui setiap poin yang kamu kumpulkan.
                </p>
            </div>

            <div class="brand-bottom">
                <div class="school-info">
                    <strong>SMPIT NURUL FIKRI BANJARMASIN</strong>
                    <span>Sistem Informasi Poin Siswa</span>
                </div>
                <div class="star-decoration">✦</div>
            </div>
        </section>

        <!-- Login Panel -->
        <section class="form-panel">
            <div class="form-content">
                <div class="welcome-label">WELCOME BACK!</div>
                <h2 class="form-title">Selamat Datang <span>👋</span></h2>
                <p class="form-description">
                    Masuk ke akun StarPoin kamu untuk melanjutkan aktivitas dan melihat perkembangan poinmu.
                </p>

                <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    @if ($errors->any())
                        <div class="alert-error" style="color:#991B1B;background:#FEE2E2;border:1px solid #FCA5A5;padding:10px 12px;border-radius:8px;margin-bottom:14px;font-size:13px;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Username -->
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-input" placeholder="Masukkan username kamu" autocomplete="username" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password kamu" autocomplete="current-password" required>
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-button">
                        <span>Masuk ke StarPoin</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <!-- Help Information -->
                <div class="divider"><span>INFORMATION</span></div>

                <div class="forgot-password">
                    <a href="{{ url('/lupa-sandi') }}" class="forgot-password-link">
                        <i class="fa-solid fa-lock"></i>
                        Lupa Kata Sandi?
                    </a>
                </div>

                <footer class="form-footer">
                    © 2026 StarPoin · SMPIT Nurul Fikri Banjarmasin
                </footer>
            </div>
        </section>
    </main>

    <!-- JavaScript: Toggle Password -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            eyeIcon.innerHTML = isPassword
                ? `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 3-.5"/>
                `
                : `
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
        });
    </script>
</body>
</html>