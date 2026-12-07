
@extends('layouts.app')

@section('title', 'Informasi | StarPoin')
@section('page-title', 'Informasi Aplikasi')
@section('page-subtitle', 'Informasi mengenai aplikasi dan pengembang StarPoin')

@section('content')

<div class="info-wrapper">

    <!-- HEADER INFORMASI -->
    <div class="info-hero">
        <div class="info-hero-content">
            <span class="info-hero-label">
                <i class="fa-solid fa-circle-info"></i>
                TENTANG APLIKASI
            </span>

            <h2>Mengenal StarPoin</h2>

            <p>
                Sistem informasi pengelolaan poin prestasi dan pelanggaran
                siswa SMPIT Nurul Fikri untuk mendukung pembentukan
                karakter, kedisiplinan, dan akhlak mulia.
            </p>

            <div class="info-hero-tags">
                <span><i class="fa-solid fa-graduation-cap"></i> Jenjang SMP</span>
                <span><i class="fa-solid fa-shield-heart"></i> Pembinaan Karakter</span>
            </div>
        </div>

        <div class="info-hero-illustration">
            <div class="info-illustration-circle">
                <i class="fa-solid fa-star"></i>
            </div>
            <span class="illustration-star star-one">✦</span>
            <span class="illustration-star star-two">✧</span>
            <span class="illustration-star star-three">✦</span>
        </div>
    </div>

    <!-- TENTANG APLIKASI -->
    <div class="info-section-heading">
        <div>
            <h3>Tentang StarPoin</h3>
            <p>Mengenal fungsi dan tujuan penggunaan aplikasi</p>
        </div>
    </div>

    <div class="info-about-grid">

        <div class="info-about-card">
            <div class="info-card-icon purple">
                <i class="fa-solid fa-laptop-code"></i>
            </div>

            <h4>Apa itu StarPoin?</h4>

            <p>
                StarPoin merupakan aplikasi berbasis web yang digunakan
                untuk membantu sekolah dalam mengelola pencatatan poin
                prestasi dan pelanggaran siswa secara terstruktur.
            </p>
        </div>

        <div class="info-about-card">
            <div class="info-card-icon green">
                <i class="fa-solid fa-bullseye"></i>
            </div>

            <h4>Tujuan Aplikasi</h4>

            <p>
                Membantu menciptakan lingkungan sekolah yang tertib,
                disiplin, dan positif melalui pencatatan aktivitas
                siswa serta pemantauan perkembangan karakter.
            </p>
        </div>

        <div class="info-about-card">
            <div class="info-card-icon orange">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>

            <h4>Manfaat Aplikasi</h4>

            <p>
                Memudahkan pihak sekolah dalam memantau perkembangan
                siswa, memberikan apresiasi atas prestasi, serta
                melakukan pembinaan terhadap pelanggaran.
            </p>
        </div>

    </div>

    <!-- SISTEM POIN -->
    <div class="info-section-heading">
        <div>
            <h3>Sistem Poin Siswa</h3>
            <p>Penjelasan mengenai pencatatan prestasi dan pelanggaran</p>
        </div>
    </div>

    <div class="info-point-grid">

        <div class="info-point-card achievement">
            <div class="info-point-header">
                <div class="info-point-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <span class="info-point-label">POIN POSITIF</span>
            </div>

            <h4>Poin Prestasi</h4>

            <p>
                Poin yang diberikan kepada siswa atas pencapaian,
                perilaku positif, kontribusi, dan kegiatan baik
                yang dilakukan di lingkungan sekolah.
            </p>

            <div class="info-point-examples">
                <span><i class="fa-solid fa-check-circle"></i> Prestasi akademik</span>
                <span><i class="fa-solid fa-check-circle"></i> Prestasi nonakademik</span>
                <span><i class="fa-solid fa-check-circle"></i> Kegiatan keagamaan</span>
                <span><i class="fa-solid fa-check-circle"></i> Kepemimpinan dan kedisiplinan</span>
            </div>
        </div>

        <div class="info-point-card violation">
            <div class="info-point-header">
                <div class="info-point-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="info-point-label">POIN NEGATIF</span>
            </div>

            <h4>Poin Pelanggaran</h4>

            <p>
                Poin yang dicatat ketika siswa melakukan tindakan
                yang tidak sesuai dengan peraturan dan tata tertib
                yang berlaku di sekolah.
            </p>

            <div class="info-point-examples">
                <span><i class="fa-solid fa-check-circle"></i> Pelanggaran ringan</span>
                <span><i class="fa-solid fa-check-circle"></i> Pelanggaran sedang</span>
                <span><i class="fa-solid fa-check-circle"></i> Pelanggaran berat</span>
                <span><i class="fa-solid fa-check-circle"></i> Pembinaan kedisiplinan</span>
            </div>
        </div>

    </div>

    <!-- PREDIKAT KARAKTER -->
    <div class="info-section-heading">
        <div>
            <h3>Predikat Karakter Siswa</h3>
            <p>Gambaran kategori perkembangan karakter berdasarkan rekap poin</p>
        </div>
    </div>

    <div class="info-predicate-card">

        <div class="info-predicate-item">
            <div class="predicate-indicator very-good"></div>
            <div>
                <strong>Sangat Baik</strong>
                <p>Menunjukkan perilaku dan kedisiplinan yang sangat baik.</p>
            </div>
        </div>

        <div class="info-predicate-item">
            <div class="predicate-indicator good"></div>
            <div>
                <strong>Baik</strong>
                <p>Menunjukkan perkembangan karakter dan perilaku yang baik.</p>
            </div>
        </div>

        <div class="info-predicate-item">
            <div class="predicate-indicator enough"></div>
            <div>
                <strong>Cukup</strong>
                <p>Masih perlu meningkatkan kedisiplinan dan perilaku positif.</p>
            </div>
        </div>

        <div class="info-predicate-item">
            <div class="predicate-indicator guidance"></div>
            <div>
                <strong>Perlu Pembinaan</strong>
                <p>Membutuhkan pendampingan dan pembinaan lebih lanjut.</p>
            </div>
        </div>

        <div class="info-predicate-note">
            <i class="fa-solid fa-circle-info"></i>
            <span>
                Kategori di atas merupakan penjelasan umum. Batas nilai
                setiap predikat mengikuti ketentuan yang ditetapkan sekolah.
            </span>
        </div>

    </div>


    <!-- TIM PENGEMBANG -->
    <div class="info-section-heading">
        <div>
            <h3>Tim Pengembang</h3>
            <p>Orang-orang di balik pengembangan aplikasi StarPoin</p>
        </div>
    </div>

    <div class="info-developer-grid">

        <!-- FRONTEND DEVELOPER -->
        <div class="info-developer-card">
            <div class="developer-photo-wrapper">
                <img
                    src=""
                    alt="Foto Radita Nabila Shofa"
                    class="developer-photo"
                >
                <span class="developer-photo-status"></span>
            </div>

            <div class="developer-information">
                <span class="developer-role">FRONTEND DEVELOPER</span>

                <h3>Radita Nabila Shofa</h3>

                <p>
                    Bertanggung jawab dalam merancang dan mengembangkan
                    tampilan antarmuka StarPoin agar menarik, nyaman,
                    dan mudah digunakan.
                </p>

                <div class="developer-skills">
                    <span><i class="fa-solid fa-palette"></i> Desain Antarmuka</span>
                    <span><i class="fa-solid fa-code"></i> Pengembangan Frontend</span>
                </div>
            </div>

            <div class="developer-decoration">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
        </div>

        <!-- BACKEND DEVELOPER -->
        <div class="info-developer-card">
            <div class="developer-photo-wrapper">
                <img
                    src=""
                    alt="Foto Ismatul Hawa"
                    class="developer-photo"
                >
                <span class="developer-photo-status"></span>
            </div>

            <div class="developer-information">
                <span class="developer-role">BACKEND DEVELOPER</span>

                <h3>Ismatul Hawa</h3>

                <p>
                    Bertanggung jawab dalam mengembangkan sistem,
                    mengelola basis data, serta memastikan proses
                    dan fungsi aplikasi berjalan dengan baik.
                </p>

                <div class="developer-skills">
                    <span><i class="fa-solid fa-database"></i> Pengelolaan Data</span>
                    <span><i class="fa-solid fa-gears"></i> Pengembangan Sistem</span>
                </div>
            </div>

            <div class="developer-decoration">
                <i class="fa-solid fa-server"></i>
            </div>
        </div>

    </div>


    <!-- VERSI APLIKASI -->
    <div class="info-version-card">
        <div class="info-version-icon">
            <i class="fa-solid fa-cube"></i>
        </div>

        <div class="info-version-text">
            <strong>StarPoin SMP</strong>
            <span>Sistem Informasi Poin Siswa SMPIT Nurul Fikri</span>
        </div>

        <div class="info-version-number">
            <span>VERSI APLIKASI</span>
            <strong>1.0.0</strong>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="info-footer">
        <p>
            <i class="fa-solid fa-star"></i>
            StarPoin SMPIT Nurul Fikri
        </p>
        <span>Membangun karakter, menghargai prestasi, membentuk generasi berakhlak mulia.</span>
    </div>

</div>

@endsection
