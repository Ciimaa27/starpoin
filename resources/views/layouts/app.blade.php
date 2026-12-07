
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'StarPoin')</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>
<body>

    @if (request()->is('siswa/*'))

        <!-- Portal Khusus Siswa -->
        @yield('content')

    @else

        <div class="admin-container">

            <!-- Sidebar sesuai role -->
            @if (request()->is('guru/*'))
                @include('layouts.sidebar-guru')
            @else
                @include('layouts.sidebar-admin')
            @endif

            <!-- Bagian Konten -->
            <main class="main-content">

                <!-- Navbar sesuai role -->
                @if (request()->is('guru/*'))
                    @include('layouts.navbar-guru')
                @else
                    @include('layouts.navbar-admin')
                @endif

                <!-- Isi Halaman -->
                <section class="page-content">
                    @yield('content')
                </section>

            </main>
        </div>

    @endif

    <!-- JavaScript Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');

            if (!sidebar || !toggle) return;

            let overlay = document.querySelector('.sidebar-overlay');

            if (!overlay) {
                overlay = document.createElement('div');
                overlay.className = 'sidebar-overlay';
                document.body.appendChild(overlay);
            }

            function bukaSidebar() {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.classList.add('sidebar-open');
                toggle.setAttribute('aria-expanded', 'true');
            }

            function tutupSidebar() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.classList.remove('sidebar-open');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('active')) {
                    tutupSidebar();
                } else {
                    bukaSidebar();
                }
            });

            overlay.addEventListener('click', tutupSidebar);

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    tutupSidebar();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) {
                    tutupSidebar();
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>
