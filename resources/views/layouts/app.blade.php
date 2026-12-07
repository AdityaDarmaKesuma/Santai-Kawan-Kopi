<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Stok') · Santai Kawan Kopi</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <!-- Terapkan tema tersimpan sebelum halaman tampil agar tidak berkedip -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
    </script>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <!-- Pesan sesi dibaca oleh resources/js/app.js -->
    <div id="flash-data" hidden data-success="{{ session('success') }}" data-error="{{ session('error') }}"></div>

    @php($user = Auth::user())
    @php($initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode(''))

    <div class="app-shell">
        <!-- Sidebar -->
        <aside class="app-sidebar" aria-label="Menu utama">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Santai Kawan Kopi">
                <div>
                    <div class="brand-name">Santai Kawan Kopi</div>
                    <div class="brand-sub">Sistem Manajemen Stok</div>
                </div>
            </a>

            <nav class="nav flex-column">
                <div class="nav-section">Menu Utama</div>
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="fas fa-gauge"></i> Dashboard
                </a>

                <div class="nav-section">Transaksi</div>
                <a class="nav-link {{ request()->routeIs('inbounds.*') ? 'active' : '' }}" href="{{ route('inbounds.index') }}">
                    <i class="fas fa-arrow-down"></i> Barang Masuk
                </a>
                <a class="nav-link {{ request()->routeIs('outbounds.*') ? 'active' : '' }}" href="{{ route('outbounds.index') }}">
                    <i class="fas fa-arrow-up"></i> Barang Keluar
                </a>

                @can('isOwner')
                <div class="nav-section">Data Master</div>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="fas fa-box"></i> Bahan Baku
                </a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="fas fa-tags"></i> Kategori
                </a>

                <div class="nav-section">Laporan & Pengaturan</div>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="fas fa-file-lines"></i> Laporan Stok
                </a>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="fas fa-users"></i> Kelola Pengguna
                </a>
                @endcan
            </nav>

            <div class="sidebar-footer">
                Login sebagai <strong class="text-white">{{ $user->role === 'owner' ? 'Owner' : 'Staf' }}</strong>
            </div>
        </aside>
        <div class="sidebar-backdrop"></div>

        <!-- Area Utama -->
        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="btn btn-outline-secondary btn-icon d-lg-none" data-sidebar-toggle aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="d-none d-md-block text-body-secondary small">
                    <i class="far fa-calendar me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                </div>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-icon" data-theme-toggle aria-label="Ganti tema">
                        <i class="fas fa-moon"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn d-flex align-items-center gap-2 border-0 px-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar">{{ $initials }}</span>
                            <span class="d-none d-md-block text-start lh-sm">
                                <span class="d-block fw-semibold small">{{ $user->name }}</span>
                                <span class="d-block text-body-secondary" style="font-size: 0.75rem;">{{ $user->role === 'owner' ? 'Owner' : 'Staf' }}</span>
                            </span>
                            <i class="fas fa-chevron-down small text-body-secondary"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fas fa-user me-2"></i> Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fas fa-right-from-bracket me-2"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @yield('content')
            </main>

            <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} Santai Kawan Kopi Yogyakarta</span>
                <span>Sistem Informasi Manajemen Stok Barang</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
