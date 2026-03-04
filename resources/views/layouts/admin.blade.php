<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — FORRIS TRAVEL CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w: 260px;
            --topbar-h: 60px;
            --navy: #0F1E3C;
            --navy-light: #162B52;
            --blue: #1D56CE;
            --blue-hover: #2563EB;
            --bg: #F5F7FC;
            --text: #1E293B;
            --text-muted: #64748B;
            --white: #FFFFFF;
            --border: #E2E8F0;
            --green: #10B981;
            --red: #EF4444;
            --orange: #F59E0B;
        }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--navy);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            height: var(--topbar-h);
        }

        .sidebar-logo h1 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar-logo h1 span { color: #38BDF8; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 0;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .nav-section {
            padding: 8px 24px 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            margin-top: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 24px;
            font-size: 14.5px;
            font-weight: 500;
            color: rgba(255,255,255,0.65);
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .nav-item:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }

        .nav-item.active {
            color: #fff;
            background: rgba(29, 86, 206, 0.25);
            border-left-color: var(--blue);
        }

        .nav-item .icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 12px;
            color: rgba(255,255,255,0.3);
        }

        /* ── Main area ── */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
        }

        .burger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }

        .burger svg {
            width: 24px;
            height: 24px;
            fill: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .topbar-user-info {
            text-align: right;
        }

        .topbar-user-info .name {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        .topbar-user-info .role {
            font-size: 12px;
            color: var(--text-muted);
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--blue);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-toggle {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 0;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 8px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            min-width: 180px;
            overflow: hidden;
            z-index: 200;
        }

        .dropdown.open .dropdown-menu { display: block; }

        .dropdown-item {
            display: block;
            padding: 10px 16px;
            font-size: 14px;
            color: var(--text);
            transition: background 0.15s;
        }

        .dropdown-item:hover {
            background: var(--bg);
        }

        .dropdown-item.danger { color: var(--red); }

        /* ── Content ── */
        .content {
            padding: 28px 32px;
        }

        /* ── Overlay ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 90;
        }

        /* ── Tables ── */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h3 {
            font-size: 16px;
            font-weight: 600;
        }

        .card-body { padding: 0; }
        .card-body.padded { padding: 24px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            text-align: left;
            padding: 10px 24px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }

        table td {
            padding: 12px 24px;
            font-size: 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        table tr:last-child td { border-bottom: none; }

        /* ── Badges ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-green  { background: #D1FAE5; color: #065F46; }
        .badge-yellow { background: #FEF3C7; color: #92400E; }
        .badge-red    { background: #FEE2E2; color: #991B1B; }
        .badge-blue   { background: #DBEAFE; color: #1E40AF; }
        .badge-gray   { background: #F1F5F9; color: #475569; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
        }

        .btn-primary:hover { background: var(--blue-hover); }

        .btn-sm { padding: 5px 12px; font-size: 13px; }

        /* ── Stats grid ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        /* ── Responsive ── */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main { margin-left: 0; }
            .burger { display: block; }
            .content { padding: 20px 16px; }
            .stats-grid { grid-template-columns: 1fr; }
            .topbar { padding: 0 16px; }
            table th, table td { padding: 10px 14px; }
        }

        @yield('styles')
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <h1>Forris <span>T.</span></h1>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">Главное</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon">📊</span> Дашборд
            </a>

            <div class="nav-section">Каталог</div>
            <a href="{{ route('admin.tours.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}">
                <span class="icon">🌍</span> Туры
            </a>
            <a href="{{ route('admin.flights.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.flights.*') ? 'active' : '' }}">
                <span class="icon">✈️</span> Авиабилеты
            </a>
            <a href="{{ route('admin.hotels.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}">
                <span class="icon">🏨</span> Отели
            </a>

            <div class="nav-section">Продажи</div>
            <a href="{{ route('admin.bookings.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <span class="icon">📋</span> Бронирования
            </a>
            <a href="{{ route('admin.users.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span class="icon">👥</span> Клиенты
            </a>
            <a href="{{ route('admin.payments.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <span class="icon">💳</span> Платежи
            </a>

            <div class="nav-section">Контент</div>
            <a href="{{ route('admin.blog.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                <span class="icon">📝</span> Блог
            </a>
            <a href="{{ route('admin.visa.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.visa.*') ? 'active' : '' }}">
                <span class="icon">🛂</span> Визы
            </a>
            <a href="{{ route('admin.promo.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}">
                <span class="icon">🏷️</span> Промокоды
            </a>
            <a href="{{ route('admin.banners.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span class="icon">🖼️</span> Баннеры
            </a>

            <div class="nav-section">Система</div>
            <a href="{{ route('admin.settings.index', [], false) }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="icon">⚙️</span> Настройки
            </a>
        </nav>

        <div class="sidebar-footer">
            FORRIS TRAVEL CMS v1.0
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="burger" onclick="toggleSidebar()">
                    <svg viewBox="0 0 24 24"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
                </button>
                <h2 class="topbar-title">@yield('page-title', 'Дашборд')</h2>
            </div>

            <div class="topbar-right">
                <div class="dropdown" id="userDropdown">
                    <button class="dropdown-toggle" onclick="toggleDropdown()">
                        <div class="topbar-user-info">
                            <div class="name">{{ auth()->user()->name }}</div>
                            <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    </button>
                    <div class="dropdown-menu">
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">Профиль</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;">
                                Выйти
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="content">
            @if (session('success'))
                <div style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:8px;padding:12px 20px;margin-bottom:20px;color:#065F46;font-size:14px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:8px;padding:12px 20px;margin-bottom:20px;color:#991B1B;font-size:14px;">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('open');
        }

        function toggleDropdown() {
            document.getElementById('userDropdown').classList.toggle('open');
        }

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            const dd = document.getElementById('userDropdown');
            if (dd && !dd.contains(e.target)) {
                dd.classList.remove('open');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
