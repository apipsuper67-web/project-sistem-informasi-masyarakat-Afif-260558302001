<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Beranda') · E-Report</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body>
        <div class="app-shell">
            <aside class="sidebar" id="app-sidebar">
                <a class="brand" href="{{ route('laporan.index') }}">
                    <span class="brand-mark">e</span>
                    <span><strong>E-Report</strong><small>Suara warga, aksi nyata</small></span>
                </a>

                @auth
                    <div class="profile-card">
                        <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="profile-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ ucfirst(auth()->user()->role) }}</span>
                        </div>
                        <span class="online-dot" aria-label="Online"></span>
                    </div>
                @else
                    <div class="sidebar-intro">
                        <span class="eyebrow">RUANG ASPIRASI WARGA</span>
                        <p>Laporkan masalah di sekitarmu. Pantau sampai tuntas.</p>
                    </div>
                @endauth

                <span class="nav-caption">MENU UTAMA</span>
                <nav class="side-nav" aria-label="Navigasi utama">
                    <a href="{{ route('laporan.index') }}" @class(['active' => request()->routeIs('laporan.index')])>
                        <span class="nav-icon">⌂</span><span>Beranda</span>
                    </a>
                    <a href="{{ route('peta') }}" @class(['active' => request()->routeIs('peta')])>
                        <span class="nav-icon">⌖</span><span>Peta laporan</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                            <span class="nav-icon">▦</span><span>Dashboard</span>
                        </a>
                        @if (auth()->user()->role === 'warga' && auth()->user()->hasVerifiedEmail())
                            <a href="{{ route('laporan.create') }}" @class(['active' => request()->routeIs('laporan.create')])>
                                <span class="nav-icon">＋</span><span>Buat pengaduan</span>
                            </a>
                        @endif
                    @endauth
                </nav>

                <div class="sidebar-bottom">
                    <div class="sidebar-help">
                        <span class="help-icon">✦</span>
                        <strong>Ada masalah di sekitar?</strong>
                        <span>Setiap laporan membantu lingkungan jadi lebih baik.</span>
                        @auth
                            @if (auth()->user()->role === 'warga' && auth()->user()->hasVerifiedEmail())
                                <a href="{{ route('laporan.create') }}">Laporkan sekarang <span aria-hidden="true">→</span></a>
                            @else
                                <a href="{{ route('dashboard') }}">Buka dashboard <span aria-hidden="true">→</span></a>
                            @endif
                        @else
                            <a href="{{ route('register') }}">Mulai melapor <span aria-hidden="true">→</span></a>
                        @endauth
                    </div>
                    <div class="sidebar-footer">
                        <span>© {{ now()->year }} E-Report</span>
                        <span>Layanan publik digital</span>
                    </div>
                </div>
            </aside>

            <div class="main-shell">
                <header class="topbar">
                    <button class="mobile-menu" type="button" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">
                        <span></span><span></span><span></span>
                    </button>
                    <form class="top-search" action="{{ route('laporan.index') }}" method="GET" role="search">
                        <span aria-hidden="true">⌕</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari laporan atau nomor tiket...">
                        <kbd>⌘ K</kbd>
                    </form>
                    <div class="topbar-actions">
                        <a class="icon-button" href="{{ route('peta') }}" aria-label="Lihat peta">⌖</a>
                        @auth
                            <a class="top-user" href="{{ route('dashboard') }}">
                                <span class="avatar avatar-small">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="top-user-name">{{ auth()->user()->name }}</span>
                            </a>
                        @else
                            <a class="button button-outline button-small" href="{{ route('login') }}">Masuk</a>
                            <a class="button button-primary button-small" href="{{ route('register') }}">Daftar</a>
                        @endauth
                    </div>
                </header>

                <main class="page-content">
                    @if (session('status'))
                        <div class="notice notice-success" role="status">
                            <span aria-hidden="true">✓</span>{{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="notice notice-error" role="alert">
                            <span aria-hidden="true">!</span>
                            <div>
                                <strong>Periksa kembali data yang dimasukkan.</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            const menuButton = document.querySelector('.mobile-menu');
            const sidebar = document.querySelector('#app-sidebar');

            menuButton?.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('sidebar-open');
                menuButton.setAttribute('aria-expanded', String(isOpen));
            });
        </script>
        @stack('scripts')
    </body>
</html>
