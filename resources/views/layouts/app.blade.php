<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — SIM-PRAKTIKUM SI-6 Laravel 13</title>
    <link rel="stylesheet" href="{{ asset('css/portal-praktikum.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-square">SP</div>
                <div>
                    <div class="brand-title">SIM-SI6</div>
                    <div class="brand-sub">Laravel 13 App</div>
                </div>
            </div>

            <div class="sidebar-label">NAVIGASI</div>
            <nav class="sidebar-nav">
                <a href="{{ route('main') }}" class="nav-item {{ request()->routeIs('main') ? 'active' : '' }}">
                    <span class="nav-icon-circle">H</span>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('inventori.index') }}" class="nav-item {{ request()->routeIs('inventori.*') ? 'active' : '' }}">
                    <span class="nav-icon-circle">I</span>
                    <span>Inventori</span>
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="nav-item {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <span class="nav-icon-circle">M</span>
                    <span>Mahasiswa</span>
                </a>
                <a href="{{ route('dosen.index') }}" class="nav-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <span class="nav-icon-circle">D</span>
                    <span>Dosen</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="user-circle-teal">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div class="user-meta-name">{{ auth()->user()->name }}</div>
                        <div class="user-meta-sub">{{ auth()->user()->identitas_sub }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('signout') }}">
                    @csrf
                    <button type="submit" class="btn-signout">Sign-Out</button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <div class="topbar-title">SIM-PRAKTIKUM SI-6</div>
                    <div class="topbar-breadcrumb">@yield('breadcrumb', 'Beranda / Ringkasan Sesi Terautentikasi')</div>
                </div>
                <div class="session-pill">
                    <span class="session-dot"></span>
                    <span>Sesi Aktif: {{ auth()->user()->username }}</span>
                </div>
            </header>

            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="watermark-badge">Cathryne | 0702241051</div>
</body>
</html>
