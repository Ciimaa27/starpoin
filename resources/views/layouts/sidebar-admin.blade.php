
<aside class="sidebar" id="sidebar">

    <!-- LOGO DAN NAMA APLIKASI -->
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo StarPoin">

        <div class="sidebar-brand-text">
            <h2>StarPoin</h2>
            <span>SMPIT Nurul Fikri</span>
        </div>
    </div>

    <!-- MENU SIDEBAR -->
    <nav class="sidebar-menu">
        <p class="menu-label">MENU UTAMA</p>

        <!-- DASHBOARD -->
        <a href="{{ url('/admin/dashboard') }}"
            class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <!-- KELOLA AKUN -->
        <a href="{{ url('/admin/kelola-akun') }}"
            class="menu-item {{ request()->is('admin/kelola-akun') ? 'active' : '' }}">
            <i class="fa-solid fa-users-gear"></i>
            <span>Kelola Akun</span>
        </a>

        <!-- DATA SISWA DAN KENAIKAN KELAS -->
        <a href="{{ url('/admin/data-siswa') }}"
            class="menu-item {{ request()->is('admin/data-siswa') || request()->is('admin/kenaikan-kelas') ? 'active' : '' }}">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Data Siswa</span>
        </a>

        <!-- POIN PRESTASI -->
        <a href="{{ url('/admin/poin-prestasi') }}"
            class="menu-item {{ request()->is('admin/poin-prestasi') ? 'active' : '' }}">
            <i class="fa-solid fa-trophy"></i>
            <span>Poin Prestasi</span>
        </a>

        <!-- PELANGGARAN -->
        <a href="{{ url('/admin/pelanggaran') }}"
            class="menu-item {{ request()->is('admin/pelanggaran') ? 'active' : '' }}">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Poin Pelanggaran</span>
        </a>

        <!-- LAPORAN -->
        <a href="{{ url('/admin/laporan') }}"
            class="menu-item {{ request()->is('admin/laporan') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-column"></i>
            <span>Laporan</span>
        </a>

        <!-- INFORMASI -->
        <a href="{{ url('/admin/informasi') }}"
            class="menu-item {{ request()->is('admin/informasi') ? 'active' : '' }}">
            <i class="fa-solid fa-circle-info"></i>
            <span>Informasi</span>
        </a>

        <!-- ARSIP -->
        <a href="{{ url('/admin/arsip') }}"
            class="menu-item {{ request()->is('admin/arsip') ? 'active' : '' }}">
            <i class="fa-solid fa-box-archive"></i>
            <span>Arsip</span>
        </a>
    </nav>

    <!-- TOMBOL KELUAR -->
    <div class="sidebar-bottom">
        <a href="#" class="menu-item logout-item" id="btnLogout">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>
    </div>

</aside>


<!-- ===================================
     MODAL KONFIRMASI LOGOUT
=================================== -->

<div class="logout-modal-overlay" id="logoutModal">

    <div class="logout-modal">

        <div class="logout-modal-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h3>Keluar dari StarPoin?</h3>

        <p>
            Apakah Anda yakin ingin keluar dari akun Anda?
            Pastikan semua aktivitas sudah selesai.
        </p>

        <div class="logout-modal-actions">

            <button type="button" class="btn-cancel-logout" id="btnBatalLogout">
                Batal
            </button>

            <a href="{{ url('/') }}" class="btn-confirm-logout">
                Ya, Keluar
            </a>

        </div>

    </div>

</div>


<!-- ===================================
     JAVASCRIPT SIDEBAR DAN LOGOUT
=================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MODAL LOGOUT
    const btnLogout = document.getElementById('btnLogout');
    const logoutModal = document.getElementById('logoutModal');
    const btnBatal = document.getElementById('btnBatalLogout');

    // Membuka modal logout
    if (btnLogout && logoutModal) {
        btnLogout.addEventListener('click', function (event) {
            event.preventDefault();
            logoutModal.classList.add('show');
        });
    }

    // Menutup modal melalui tombol Batal
    if (btnBatal && logoutModal) {
        btnBatal.addEventListener('click', function () {
            logoutModal.classList.remove('show');
        });
    }

    // Menutup modal ketika klik area luar
    if (logoutModal) {
        logoutModal.addEventListener('click', function (event) {
            if (event.target === logoutModal) {
                logoutModal.classList.remove('show');
            }
        });
    }

    // Menutup modal dengan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && logoutModal) {
            logoutModal.classList.remove('show');
        }
    });

});
</script>
