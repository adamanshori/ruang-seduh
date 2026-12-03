<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Ruang Seduh</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <style>
        .admin-shell {
            min-height: 100vh;
            background-color: #f4ece1;
        }
        .admin-sidebar {
            width: 260px;
            background-color: var(--coffee-dark);
            color: #e8d9c5;
            flex-shrink: 0;
        }
        .admin-sidebar .brand {
            color: var(--accent);
            letter-spacing: 1px;
        }
        .admin-sidebar .nav-link {
            color: #e8d9c5;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: var(--coffee);
            color: #fff;
        }
        .admin-sidebar .nav-link.active {
            border-left: 4px solid var(--accent);
        }
        .admin-topbar {
            background-color: #fff;
            border-bottom: 1px solid #e5d8c8;
        }
        .stat-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(47, 29, 19, 0.08);
        }
        .table-thumb {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="admin-shell d-flex flex-column flex-lg-row">
    <aside class="admin-sidebar p-3 d-flex flex-column">
        <div class="pb-3 mb-3 border-bottom border-secondary">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none brand fs-5 fw-bold d-block">
                RUANG SEDUH
            </a>
            <small class="text-light opacity-75">Panel Administrator</small>
        </div>

        <nav class="nav flex-column flex-grow-1">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">
                Produk / Menu
            </a>
            <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">
                Artikel / Berita
            </a>
            <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                Galeri
            </a>
            <a class="nav-link {{ request()->routeIs('admin.company-profiles.*') ? 'active' : '' }}" href="{{ route('admin.company-profiles.index') }}">
                Profil Perusahaan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.menus') }}">
                Laporan PDF
            </a>
        </nav>

        <div class="pt-3 border-top border-secondary d-grid gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm" target="_blank">Lihat Website Publik</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-coffee btn-sm w-100">Logout</button>
            </form>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h5 fw-bold mb-0">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    Login sebagai: <strong>{{ session('admin_user_name', 'Admin') }}</strong>
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
