<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Administrator MKI</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- CSS MKI -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body class="admin-dashboard-page">

    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <!-- Logo -->
            <div class="admin-sidebar-brand">
                <img src="{{ asset('images/logomki.png') }}"
                     alt="Logo Master Kuliner Indonesia">
                <p>ADMINISTRATOR</p>
            </div>

            <!-- Menu Utama -->
            <div class="admin-sidebar-menu">

                <p class="admin-menu-label">MENU UTAMA</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <p class="admin-menu-label mt-4">
                    MANAJEMEN DATA
                </p>

                <a href="{{ route('admin.brands.index') }}"
                class="admin-menu-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">

                    <i class="bi bi-shop"></i>
                    <span>Data Brand</span>

                </a>

                <a href="{{ route('admin.paket-kemitraan.index') }}"
                class="admin-menu-link {{ request()->routeIs('admin.paket-kemitraan.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Paket Kemitraan</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                class="admin-menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Administrator</span>
                </a>

            </div>

            <!-- Logout -->
            <div class="admin-sidebar-bottom">

                <div class="admin-user-info">
                    <i class="bi bi-person-circle"></i>
                    <div>
                        <strong>{{ session('admin_name') }}</strong>
                        <small>Administrator</small>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout-button">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="admin-main">

            <!-- HEADER -->
            <header class="admin-topbar">

                <div>
                    <h5>@yield('page-heading', 'Dashboard')</h5>
                    <p>PT Master Kuliner Indonesia</p>
                </div>

                <div class="admin-topbar-user">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ session('admin_name') }}</span>
                </div>

            </header>

            <!-- ISI HALAMAN -->
            <div class="admin-content">
                @yield('content')
            </div>

        </main>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>