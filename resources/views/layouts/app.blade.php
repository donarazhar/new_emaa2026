{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-MAA V.3.0')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ===== CSS CUSTOM PROPERTIES ===== */
        :root {
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-200: #bfdbfe;
            --primary-300: #93c5fd;
            --primary-400: #60a5fa;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --primary-800: #1e40af;
            --primary-900: #1e3a8a;

            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;

            --success-500: #22c55e;
            --warning-500: #f59e0b;
            --danger-500: #ef4444;

            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
            --topbar-height: 64px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --radius-sm: 6px;
            --radius: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--gray-50);
            min-height: 100vh;
            color: var(--gray-800);
            font-size: 14px;
            line-height: 1.6;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray-400);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid var(--gray-200);
            transition: var(--transition);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar.collapsed .sidebar-logo-text,
        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .submenu-text,
        .sidebar.collapsed .menu-arrow {
            opacity: 0;
            width: 0;
            overflow: hidden;
            white-space: nowrap;
        }

        .sidebar.collapsed .sidebar-logo {
            justify-content: center;
            padding: 0;
        }

        .sidebar.collapsed .menu-link {
            justify-content: center;
            padding: 12px;
        }

        .sidebar.collapsed .menu-icon {
            margin: 0;
        }

        .sidebar.collapsed .submenu {
            position: absolute;
            left: var(--sidebar-collapsed);
            top: 0;
            width: 220px;
            background: white;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-10px);
        }

        .sidebar.collapsed .menu-item:hover .submenu {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        /* Sidebar Header */
        .sidebar-header {
            height: var(--topbar-height);
            padding: 0 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--gray-100);
            flex-shrink: 0;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: var(--transition);
        }

        .sidebar-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-logo-text {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--gray-900);
            transition: var(--transition);
        }

        .sidebar-logo-text span {
            color: var(--primary-600);
        }

        /* Sidebar Menu */
        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
        }

        .menu-section {
            margin-bottom: 24px;
        }

        .menu-section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-400);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .sidebar.collapsed .menu-section-title {
            text-align: center;
            padding: 0;
        }

        .menu-item {
            position: relative;
            margin-bottom: 2px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: var(--radius);
            transition: var(--transition);
            cursor: pointer;
            font-weight: 500;
        }

        .menu-link:hover {
            background: var(--gray-100);
            color: var(--gray-900);
        }

        .menu-link.active {
            background: var(--primary-50);
            color: var(--primary-700);
        }

        .menu-link.active .menu-icon {
            color: var(--primary-600);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            color: var(--gray-500);
            transition: var(--transition);
        }

        .menu-text {
            flex: 1;
            font-size: 14px;
            transition: var(--transition);
        }

        .menu-arrow {
            font-size: 10px;
            transition: transform 0.2s ease;
            color: var(--gray-400);
        }

        .menu-link.expanded .menu-arrow {
            transform: rotate(90deg);
        }

        /* Submenu */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding-left: 20px;
        }

        .submenu.show {
            max-height: 500px;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            color: var(--gray-600);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            position: relative;
            margin: 2px 0;
        }

        .submenu-link::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--gray-300);
            border-radius: 50%;
            transition: var(--transition);
        }

        .submenu-link:hover {
            background: var(--gray-100);
            color: var(--gray-900);
        }

        .submenu-link:hover::before {
            background: var(--primary-500);
        }

        .submenu-link.active {
            color: var(--primary-700);
            background: var(--primary-50);
        }

        .submenu-link.active::before {
            background: var(--primary-600);
            transform: scale(1.3);
        }

        /* Nested Submenu */
        .nested-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding-left: 16px;
        }

        .nested-submenu.show {
            max-height: 300px;
        }

        .submenu-link.has-children .submenu-arrow {
            margin-left: auto;
            font-size: 9px;
            transition: transform 0.2s ease;
        }

        .submenu-link.has-children.expanded .submenu-arrow {
            transform: rotate(90deg);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--gray-100);
            flex-shrink: 0;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            z-index: 999;
            transition: var(--transition);
        }

        .sidebar.collapsed~.main-wrapper .topbar {
            left: var(--sidebar-collapsed);
        }

        .topbar-toggle {
            width: 36px;
            height: 36px;
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            border-radius: var(--radius);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .topbar-toggle:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
        }

        .topbar-title {
            flex: 1;
        }

        .topbar-title h1 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--gray-900);
            margin: 0;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: var(--gray-500);
            border-radius: var(--radius);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: var(--transition);
        }

        .topbar-btn:hover {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .topbar-btn .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 18px;
            height: 18px;
            background: var(--danger-500);
            color: white;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px 6px 6px;
            border: 1px solid var(--gray-200);
            background: white;
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: var(--transition);
        }

        .user-dropdown:hover {
            border-color: var(--gray-300);
            background: var(--gray-50);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }

        .user-info {
            text-align: left;
        }

        .user-name {
            font-weight: 600;
            color: var(--gray-900);
            font-size: 13px;
            line-height: 1.2;
        }

        .user-role {
            font-size: 11px;
            color: var(--gray-500);
        }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
        }

        .sidebar.collapsed~.main-wrapper {
            margin-left: var(--sidebar-collapsed);
        }

        .main-content {
            padding: calc(var(--topbar-height) + 24px) 24px 24px;
        }

        /* ===== ALERTS ===== */
        .alert {
            border: none;
            border-radius: var(--radius-md);
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .topbar {
                left: 0;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                backdrop-filter: blur(4px);
            }

            .sidebar-overlay.active {
                display: block;
            }
        }

        @media (max-width: 640px) {
            .main-content {
                padding: calc(var(--topbar-height) + 16px) 16px 16px;
            }

            .user-info {
                display: none;
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .card {
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .card-body {
            padding: 20px;
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <div class="sidebar-logo-text">E-MAA <span>V.3.0</span></div>
            </a>
        </div>

        <nav class="sidebar-menu">
            {{-- Main Menu --}}
            <div class="menu-section">
                <div class="menu-section-title">Menu Utama</div>

                <div class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-home"></i></span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </div>

                {{-- E-Marbot --}}
                <div class="menu-item" data-menu="e-marbot">
                    <div class="menu-link {{ request()->routeIs('marbot.*') ? 'active expanded' : '' }}" onclick="SidebarMenu.toggle('e-marbot')">
                        <span class="menu-icon"><i class="fas fa-users"></i></span>
                        <span class="menu-text">E-Marbot</span>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </div>
                    <div class="submenu {{ request()->routeIs('marbot.*') ? 'show' : '' }}" id="submenu-e-marbot">
                        <a href="{{ route('marbot.index') }}" class="submenu-link {{ request()->routeIs('marbot.index') || request()->routeIs('marbot.show') || request()->routeIs('marbot.create') || request()->routeIs('marbot.edit') ? 'active' : '' }}">
                            <span class="submenu-text">Data Karyawan</span>
                        </a>
                        <a href="{{ route('marbot.kategori-jabatan.index') }}" class="submenu-link {{ request()->routeIs('marbot.kategori-jabatan.*') ? 'active' : '' }}">
                            <span class="submenu-text">Kategori Jabatan</span>
                        </a>
                        <a href="{{ route('marbot.kategori-eselon.index') }}" class="submenu-link {{ request()->routeIs('marbot.kategori-eselon.*') ? 'active' : '' }}">
                            <span class="submenu-text">Kategori Eselon</span>
                        </a>
                    </div>
                </div>

                {{-- Front Office --}}
                <div class="menu-item" data-menu="front-office">
                    <div class="menu-link {{ request()->routeIs('surat.*') || request()->routeIs('kategori-surat.*') || request()->routeIs('asal-surat.*') ? 'active expanded' : '' }}" onclick="SidebarMenu.toggle('front-office')">
                        <span class="menu-icon"><i class="fas fa-building"></i></span>
                        <span class="menu-text">Front Office</span>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </div>
                    <div class="submenu {{ request()->routeIs('surat.*') || request()->routeIs('kategori-surat.*') || request()->routeIs('asal-surat.*') ? 'show' : '' }}" id="submenu-front-office">
                        <a href="{{ route('asal-surat.index') }}" class="submenu-link {{ request()->routeIs('asal-surat.*') ? 'active' : '' }}">
                            <span class="submenu-text">Asal Surat</span>
                        </a>
                        <a href="{{ route('kategori-surat.index') }}" class="submenu-link {{ request()->routeIs('kategori-surat.*') ? 'active' : '' }}">
                            <span class="submenu-text">Kategori Surat</span>
                        </a>
                        <a href="{{ route('surat.index') }}" class="submenu-link {{ request()->routeIs('To run code, enable code execution and file creation in Settings > Capabilities.Continue15.04surat.*') ? 'active' : '' }}">
                            <span class="submenu-text">Transaksi Surat</span>
                        </a>
                    </div>
                </div>
                {{-- Presensi --}}
                <div class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="fas fa-clock"></i></span>
                        <span class="menu-text">Presensi</span>
                    </a>
                </div>
            </div>

            {{-- Settings --}}
            <div class="menu-section">
                <div class="menu-section-title">Pengaturan</div>

                <div class="menu-item" data-menu="pengaturan">
                    <div class="menu-link {{ request()->routeIs('pengaturan.*') ? 'active expanded' : '' }}" onclick="SidebarMenu.toggle('pengaturan')">
                        <span class="menu-icon"><i class="fas fa-cog"></i></span>
                        <span class="menu-text">Pengaturan</span>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </div>
                    <div class="submenu {{ request()->routeIs('pengaturan.*') ? 'show' : '' }}" id="submenu-pengaturan">
                        <a href="{{ route('pengaturan.activity-logs.index') }}" class="submenu-link {{ request()->routeIs('pengaturan.activity-logs.*') ? 'active' : '' }}">
                            <span class="submenu-text">Activity Logs</span>
                        </a>
                        <a href="{{ route('pengaturan.backup.index') }}" class="submenu-link {{ request()->routeIs('pengaturan.backup.*') ? 'active' : '' }}">
                            <span class="submenu-text">Backup</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </aside>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Main Wrapper --}}
    <div class="main-wrapper">
        {{-- Topbar --}}
        <header class="topbar">
            <button class="topbar-toggle" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="topbar-title">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="topbar-actions">
                <button class="topbar-btn">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </button>

                <div class="dropdown">
                    <div class="user-dropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->nama_user, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">{{ Auth::user()->nama_user }}</div>
                            <div class="user-role">{{ Auth::user()->level == 1 ? 'Administrator' : 'User' }}</div>
                        </div>
                        <i class="fas fa-chevron-down" style="font-size: 10px; color: var(--gray-400);"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px; margin-top: 8px;">
                        <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user me-2 text-muted"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2 text-muted"></i> Pengaturan</a></li>
                        <li>
                            <hr class="dropdown-divider my-2">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="main-content">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ===== SIDEBAR MENU MODULE =====
        const SidebarMenu = (function() {
            'use strict';

            const sidebar = document.getElementById('sidebar');
            const mainWrapper = document.querySelector('.main-wrapper');
            const toggleBtn = document.getElementById('toggleSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            function init() {
                // Toggle sidebar
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', toggleSidebar);
                }

                // Close on overlay click
                if (overlay) {
                    overlay.addEventListener('click', closeMobileSidebar);
                }

                // Restore state
                restoreState();

                // Handle resize
                window.addEventListener('resize', handleResize);
            }

            function toggleSidebar() {
                if (window.innerWidth > 1024) {
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
                } else {
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                }
            }

            function closeMobileSidebar() {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }

            function restoreState() {
                if (window.innerWidth > 1024) {
                    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                    if (isCollapsed) {
                        sidebar.classList.add('collapsed');
                    }
                }
            }

            function handleResize() {
                if (window.innerWidth > 1024) {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                }
            }

            function toggle(menuId) {
                const submenu = document.getElementById('submenu-' + menuId);
                const menuLink = submenu.previousElementSibling;
                const isOpen = submenu.classList.contains('show');

                // Close other menus at same level
                document.querySelectorAll('.submenu.show').forEach(openSubmenu => {
                    if (openSubmenu.id !== 'submenu-' + menuId && !openSubmenu.contains(submenu) && !submenu.contains(openSubmenu)) {
                        openSubmenu.classList.remove('show');
                        openSubmenu.previousElementSibling.classList.remove('expanded');
                    }
                });

                // Toggle current
                submenu.classList.toggle('show');
                menuLink.classList.toggle('expanded');
            }

            // Initialize on DOM ready
            document.addEventListener('DOMContentLoaded', init);

            return {
                toggle: toggle
            };
        })();

        // Auto-hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>

</html>