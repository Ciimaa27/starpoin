@php
    $namaLogin = session('auth_nama');
    $roleLogin = strtolower((string) session('auth_role', ''));
    $sessionUserId = session('auth_user_id');
    $sessionTable = session('auth_table');

    if ((empty($namaLogin) || empty($roleLogin)) && $sessionUserId) {
        $tabelCek = $sessionTable && \Illuminate\Support\Facades\Schema::hasTable($sessionTable)
            ? [$sessionTable]
            : ['pengguna', 'users'];

        foreach ($tabelCek as $tabel) {
            if (!\Illuminate\Support\Facades\Schema::hasTable($tabel)) {
                continue;
            }

            $akunSession = \Illuminate\Support\Facades\DB::table($tabel)
                ->where('id', $sessionUserId)
                ->first();

            if ($akunSession) {
                $namaLogin = $namaLogin ?: (
                    $akunSession->nama
                    ?? $akunSession->nama_lengkap
                    ?? $akunSession->name
                    ?? $akunSession->nama_pengguna
                    ?? $akunSession->username
                    ?? null
                );

                $roleLogin = $roleLogin ?: strtolower((string) (
                    $akunSession->peran
                    ?? $akunSession->role
                    ?? $akunSession->level
                    ?? $akunSession->hak_akses
                    ?? ''
                ));

                if (!empty($namaLogin)) {
                    session(['auth_nama' => $namaLogin]);
                }
                if (!empty($roleLogin)) {
                    session(['auth_role' => $roleLogin]);
                }
                break;
            }
        }
    }

    $namaGuruTampil = !empty($namaLogin) ? $namaLogin : 'Nama Guru';

    $labelRoleGuru = match ($roleLogin) {
        'walas', 'wali_kelas' => 'Wali Kelas',
        'kesiswaan' => 'Kesiswaan',
        'guru' => 'Guru',
        default => 'Guru',
    };
@endphp

<header class="topbar">

    <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="topbar-heading">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Selamat datang di StarPoin')</p>
        </div>
    </div>

    <div class="topbar-right">
        <div class="admin-profile">
            <div class="profile-avatar">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>

            <div class="profile-info">
                <strong>{{ $namaGuruTampil }}</strong>
                <span>{{ $labelRoleGuru }}</span>
            </div>
        </div>
    </div>

</header>