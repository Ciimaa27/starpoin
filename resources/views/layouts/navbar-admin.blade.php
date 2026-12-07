@php
    $namaLogin = session('auth_nama');
    $roleLogin = strtolower((string) session('auth_role', ''));

    if ((empty($namaLogin) || empty($roleLogin)) && session('auth_user_id')) {
        $akunSession = \Illuminate\Support\Facades\DB::table('pengguna')
            ->where('id', session('auth_user_id'))
            ->first();

        if ($akunSession) {
            $namaLogin = $namaLogin ?: ($akunSession->nama ?? $akunSession->nama_lengkap ?? $akunSession->nama_pengguna ?? null);
            $roleLogin = $roleLogin ?: strtolower((string) ($akunSession->peran ?? $akunSession->role ?? ''));
        }
    }

    $namaLengkapTampil = !empty($namaLogin) ? $namaLogin : 'Administrator';

    $labelRole = match ($roleLogin) {
        'admin', 'administrator', 'superadmin' => 'Admin',
        'guru', 'walas', 'wali_kelas', 'kesiswaan' => 'Guru',
        'siswa' => 'Siswa',
        default => 'Pengguna',
    };

    $ikonProfil = match ($roleLogin) {
        'admin', 'administrator', 'superadmin' => 'fa-user-shield',
        'guru', 'walas', 'wali_kelas', 'kesiswaan' => 'fa-chalkboard-user',
        'siswa' => 'fa-user-graduate',
        default => 'fa-user',
    };
@endphp

<header class="topbar">

    <!-- BAGIAN KIRI -->
    <div class="topbar-left">

        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="topbar-heading">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Selamat datang di StarPoin')</p>
        </div>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="topbar-right">

        <div class="admin-profile">

            <div class="profile-avatar">
                <i class="fa-solid {{ $ikonProfil }}"></i>
            </div>

            <div class="profile-info">
                <strong>{{ $labelRole }}</strong>
                <span>{{ $namaLengkapTampil }}</span>
            </div>

        </div>

        <!-- TANGGAL -->
        <div class="topbar-date">
            <div class="topbar-date-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

            <div class="topbar-date-info">
                <span>Hari ini</span>
                <strong>{{ now()->locale('id')->translatedFormat('d F Y') }}</strong>
            </div>
        </div>

    </div>

</header>