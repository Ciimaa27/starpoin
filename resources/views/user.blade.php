
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#30318B">
    <title>Pilih Pengguna | StarPoin</title>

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
                <div class="brand-icon">
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="brand-name">StarPoin</span>
            </div>

            <div class="brand-content">
                <div class="school-logo-wrapper">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo SMPIT Nurul Fikri"
                         class="school-logo">
                </div>

                <span class="brand-label">Sistem Poin Siswa</span>

                <h1 class="brand-title">
                    Membangun Karakter,<br>
                    Mengembangkan Prestasi.
                </h1>

                <p class="brand-description">
                    Sistem apresiasi dan pembinaan karakter siswa
                    SMPIT Nurul Fikri Banjarmasin.
                </p>
            </div>

            <div class="brand-bottom">
                <div class="school-info">
                    <span>SMPIT Nurul Fikri Banjarmasin</span>
                </div>
            </div>

            <div class="star-decoration"></div>
        </section>

        <!-- BAGIAN KANAN -->
        <section class="form-panel">
            <div class="form-content user-content">

                <span class="welcome-label">SELAMAT DATANG DI STARPOIN</span>

                <h2 class="form-title">Pilih Jenis Pengguna</h2>

                <p class="form-description">
                    Silakan pilih jenis akun untuk melanjutkan ke halaman utama.
                </p>

                <div class="user-options">

                    <!-- ADMIN -->
                    <a href="{{ url('/admin/dashboard') }}" class="user-card">
                        <div class="user-card-icon admin-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="user-card-text">
                            <h3>Admin</h3>
                            <p>Pengelolaan sistem dan data sekolah</p>
                        </div>
                        <i class="fa-solid fa-chevron-right user-card-arrow"></i>
                    </a>

                    <!-- GURU -->
                        <a href="{{ route('guru.dashboard') }}" class="user-card">
                            <div class="user-card-icon guru-icon">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>

                            <div class="user-card-text">
                                <h3>Guru</h3>
                                <p>Mengelola poin prestasi dan pelanggaran siswa</p>
                            </div>

                            <i class="fa-solid fa-chevron-right user-card-arrow"></i>
                        </a>

            <!-- SISWA -->
            <a href="{{ route('siswa.dashboard') }}" class="user-card">
                <div class="user-card-icon siswa-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <div class="user-card-text">
                    <h3>Siswa</h3>
                    <p>Melihat poin dan pencapaian pribadi</p>
                </div>

                <i class="fa-solid fa-chevron-right user-card-arrow"></i>
            </a>

                </div>

                <div class="forgot-password">
                    <a href="{{ url('/') }}" class="forgot-password-link">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali ke Halaman Masuk
                    </a>
                </div>

                <div class="form-footer">
                    <p>© {{ date('Y') }} StarPoin. Semua hak dilindungi.</p>
                </div>

            </div>
        </section>

    </main>

</body>
</html>
