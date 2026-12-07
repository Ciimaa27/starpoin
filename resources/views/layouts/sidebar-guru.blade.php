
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
        <a href="{{ route('guru.dashboard') }}"
            class="menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <!-- DATA SISWA -->
        <a href="{{ route('guru.data-siswa') }}"
            class="menu-item {{ request()->routeIs('guru.data-siswa') ? 'active' : '' }}">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Data Siswa</span>
        </a>

        <!-- CATAT POIN PRESTASI -->
        <a href="{{ route('guru.poin-prestasi') }}"
            class="menu-item {{ request()->routeIs('guru.poin-prestasi') ? 'active' : '' }}">
            <i class="fa-solid fa-trophy"></i>
            <span>Catat Poin Prestasi</span>
        </a>

        <!-- CATAT PELANGGARAN -->
        <a href="{{ url('/guru/pelanggaran') }}"
            class="menu-item {{ request()->is('guru/pelanggaran*') ? 'active' : '' }}">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Catat Pelanggaran</span>
        </a>

        <!-- LAPORAN -->
        <a href="{{ url('/guru/laporan') }}"
            class="menu-item {{ request()->is('guru/laporan*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-column"></i>
            <span>Laporan</span>
        </a>

        <!-- INFORMASI -->
        <a href="{{ url('/guru/informasi') }}"
            class="menu-item {{ request()->is('guru/informasi*') ? 'active' : '' }}">
            <i class="fa-solid fa-circle-info"></i>
            <span>Informasi</span>
        </a>
    </nav>

    <!-- MENU KELUAR -->
    <div class="sidebar-bottom">
        <a href="javascript:void(0)"
            class="menu-item logout-item"
            onclick="bukaModalKeluarGuru()">

            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>
    </div>

</aside>


<!-- POP UP KONFIRMASI KELUAR -->
<div class="guru-logout-overlay" id="modalKeluarGuru" hidden>

    <div class="guru-logout-modal">

        <div class="guru-logout-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <h3>Keluar dari Akun?</h3>

        <p>
            Apakah Anda yakin ingin keluar dari akun Guru?
        </p>

        <div class="guru-logout-actions">

            <button type="button"
                class="guru-btn-cancel"
                onclick="tutupModalKeluarGuru()">
                Batal
            </button>

            <a href="{{ url('/') }}" class="guru-btn-confirm">
                Ya, Keluar
            </a>

        </div>

    </div>
</div>


<script>
    // MEMBUKA POP UP KELUAR
    function bukaModalKeluarGuru() {
        const modal = document.getElementById('modalKeluarGuru');

        if (modal) {
            modal.hidden = false;
            modal.classList.add('show');
        }
    }

    // MENUTUP POP UP KELUAR
    function tutupModalKeluarGuru() {
        const modal = document.getElementById('modalKeluarGuru');

        if (modal) {
            modal.classList.remove('show');
            modal.hidden = true;
        }
    }

    // KLIK DI LUAR POP UP
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('modalKeluarGuru');

        if (modal && event.target === modal) {
            tutupModalKeluarGuru();
        }
    });

    // TOMBOL ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalKeluarGuru();
        }
    });
</script>
