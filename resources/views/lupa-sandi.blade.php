<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#30318B">
    <title>Lupa Kata Sandi | StarPoin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <main class="login-container">

        <!-- BAGIAN KIRI -->
        <section class="brand-panel">
            <div class="brand-top">
                <div class="brand-icon">★</div>
                <div class="brand-name">Star<span>Poin.</span></div>
            </div>

            <div class="brand-content">
                <div class="school-logo-wrapper">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo SMPIT Nurul Fikri"
                         class="school-logo">
                </div>

                <span class="brand-label">Sistem Poin Siswa</span>

                <h1 class="brand-title">Menanamkan Kebaikan,<br><span>Mewujudkan Keunggulan.</span></h1>

                <p class="brand-description">
                    Catat setiap kebaikan, bangun kebiasaan positif,
                    dan jadikan setiap pencapaian lebih berarti.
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

        <!-- BAGIAN KANAN -->
        <section class="form-panel">
            <div class="form-content">

                <span class="welcome-label">PEMULIHAN AKUN</span>

                <h2 class="form-title">Lupa Kata Sandi?</h2>

                <p class="form-description">
                    Tidak perlu khawatir. Masukkan nama akun dan buat
                    kata sandi baru untuk masuk kembali ke StarPoin.
                </p>

                <form id="resetPasswordForm" method="POST" action="{{ route('password.update') }}">
                    @csrf

                    @if ($errors->any())
                        <div style="color:#991B1B;background:#FEE2E2;border:1px solid #FCA5A5;padding:10px 12px;border-radius:10px;margin-bottom:14px;font-size:12px;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- NAMA AKUN -->
                    <div class="form-group">
                        <label for="nama_akun" class="form-label">Nama Akun</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                            <input
                                type="text"
                                id="nama_akun"
                                name="nama_akun"
                                value="{{ old('nama_akun') }}"
                                class="form-input"
                                placeholder="Masukkan nama akun kamu"
                                autocomplete="username"
                                required
                            >
                        </div>
                    </div>

                    <!-- KATA SANDI BARU -->
                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi Baru</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="Masukkan kata sandi baru"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="password-toggle" data-target="password" aria-label="Tampilkan kata sandi baru">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- KONFIRMASI KATA SANDI -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-input"
                                placeholder="Masukkan ulang kata sandi baru"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-button">
                        <span>Ubah Kata Sandi</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>

                </form>

                <div class="forgot-password">
                    <a href="{{ url('/') }}" class="forgot-password-link">
                        ← Kembali ke Halaman Masuk
                    </a>
                </div>

                <div class="form-footer">
                    <p>© {{ date('Y') }} StarPoin · SMPIT Nurul Fikri Banjarmasin</p>
                </div>

            </div>
        </section>

    </main>

    <script>
        const eyeOpenSvg = `
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
        `;
        const eyeClosedSvg = `
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 3-.5"/>
        `;

        document.querySelectorAll('.password-toggle[data-target]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.target);
                const svg = button.querySelector('svg');
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                if (svg) {
                    svg.innerHTML = isPassword ? eyeClosedSvg : eyeOpenSvg;
                }
            });
        });
    </script>

</body>
</html>