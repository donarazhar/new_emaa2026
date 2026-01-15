<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-MAA V.3.0')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #0053C5;
            --primary-dark: #003d93;
            --secondary-color: #FECE00;
            --success-color: #00b060;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
            --topbar-height: 70px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            box-shadow: 4px 0 20px rgba(0, 83, 197, 0.15);
            transition: var(--transition);
            z-index: 1000;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar-header {
            height: var(--topbar-height);
            padding: 0 25px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.25rem;
            white-space: nowrap;
            transition: var(--transition);
        }

        .sidebar-logo .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--secondary-color), var(--success-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(254, 206, 0, 0.3);
        }

        .sidebar.collapsed .sidebar-logo .logo-text {
            opacity: 0;
            width: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 15px;
            overflow-y: auto;
            height: calc(100vh - var(--topbar-height));
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .menu-item {
            margin-bottom: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .menu-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: var(--secondary-color);
            transform: scaleY(0);
            transition: var(--transition);
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .menu-link:hover::before {
            transform: scaleY(1);
        }

        .menu-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .menu-link.active::before {
            transform: scaleY(1);
        }

        .menu-link i:first-child {
            width: 24px;
            text-align: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Dropdown Arrow */
        .menu-link .dropdown-arrow {
            margin-left: auto;
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .menu-link.expanded .dropdown-arrow {
            transform: rotate(90deg);
        }

        /* Submenu */
        .submenu {
            list-style: none;
            padding-left: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease-in-out;
        }

        .submenu.show {
            max-height: 1000px;
        }

        .submenu-item {
            margin: 4px 0;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px 10px 52px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            border-radius: 8px;
            transition: var(--transition);
            font-size: 0.9rem;
            position: relative;
            cursor: pointer;
        }

        .submenu-link::before {
            content: '';
            position: absolute;
            left: 30px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            transition: var(--transition);
        }

        .submenu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            padding-left: 56px;
        }

        .submenu-link:hover::before {
            background: var(--secondary-color);
            transform: translateY(-50%) scale(1.2);
        }

        .submenu-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: white;
            font-weight: 600;
        }

        .submenu-link.active::before {
            background: var(--secondary-color);
            transform: translateY(-50%) scale(1.3);
        }

        .submenu-link .dropdown-arrow {
            margin-left: auto;
            font-size: 0.7rem;
            transition: var(--transition);
        }

        .submenu-link.expanded .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* Nested Submenu (Level 3) */
        .submenu .submenu .submenu-link {
            padding-left: 70px;
            font-size: 0.85rem;
        }

        .submenu .submenu .submenu-link::before {
            left: 48px;
            width: 5px;
            height: 5px;
        }

        .submenu .submenu .submenu-link:hover {
            padding-left: 74px;
        }

        /* Menu Divider */
        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 20px 15px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: white;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            padding: 0 30px;
            gap: 25px;
            z-index: 999;
            transition: var(--transition);
        }

        .sidebar.collapsed~.main-content .topbar {
            left: var(--sidebar-collapsed);
        }

        .toggle-sidebar {
            width: 45px;
            height: 45px;
            border: none;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 83, 197, 0.2);
        }

        .toggle-sidebar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 83, 197, 0.3);
        }

        .breadcrumb-container {
            flex: 1;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-btn {
            position: relative;
            width: 45px;
            height: 45px;
            border: none;
            background: #f8f9fa;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-btn:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            border-radius: 50%;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(231, 76, 60, 0.4);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 15px;
            background: #f8f9fa;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
        }

        .user-menu:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.75rem;
            color: #7f8c8d;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: var(--transition);
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed);
        }

        .content-area {
            padding: 30px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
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
            }

            .sidebar-overlay.active {
                display: block;
            }

            .user-info {
                display: none;
            }
        }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 20px;
            font-weight: 600;
            border: none;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 83, 197, 0.3);
        }

        /* ===== ALERTS ===== */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <div class="logo-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <span class="logo-text">E-MAA V.3.0</span>
            </a>
        </div>

        <ul class="sidebar-menu">
            <!-- Dashboard -->
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- E-Marbot -->
            <li class="menu-item" data-menu="e-marbot">
                <div class="menu-link" onclick="toggleSubmenu('e-marbot')">
                    <i class="fas fa-users"></i>
                    <span>E-Marbot</span>
                    <i class="fas fa-chevron-right dropdown-arrow"></i>
                </div>
                <ul class="submenu" id="submenu-e-marbot">
                    <!-- Data Marbot -->
                    <li class="submenu-item" data-submenu="data-marbot">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('data-marbot', event)">
                            <span>Data Marbot</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-data-marbot">
                            <li class="submenu-item">
                                <a href="{{ route('marbot.index') }}" class="submenu-link {{ request()->routeIs('marbot.*') && !request()->routeIs('marbot.keluarga.*') && !request()->routeIs('marbot.anak.*') && !request()->routeIs('marbot.orangtua.*') ? 'active' : '' }}">
                                    <span>Data Karyawan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.keluarga.index') }}" class="submenu-link {{ request()->routeIs('marbot.keluarga.*') ? 'active' : '' }}">
                                    <span>Data Keluarga (Pasangan)</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.anak.index') }}" class="submenu-link {{ request()->routeIs('marbot.anak.*') ? 'active' : '' }}">
                                    <span>Data Keluarga (Anak)</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.orangtua.index') }}" class="submenu-link {{ request()->routeIs('marbot.orangtua.*') ? 'active' : '' }}">
                                    <span>Data Keluarga (Orang Tua)</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Data Kepegawaian -->
                    <li class="submenu-item" data-submenu="kepegawaian">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('kepegawaian', event)">
                            <span>Data Kepegawaian</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-kepegawaian">
                            <li class="submenu-item">
                                <a href="{{ route('marbot.jabatan.index') }}" class="submenu-link {{ request()->routeIs('marbot.jabatan.*') ? 'active' : '' }}">
                                    <span>Jabatan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.mutasi.index') }}" class="submenu-link {{ request()->routeIs('marbot.mutasi.*') ? 'active' : '' }}">
                                    <span>Mutasi</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.penugasan.index') }}" class="submenu-link {{ request()->routeIs('marbot.penugasan.*') ? 'active' : '' }}">
                                    <span>Penugasan</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Pendidikan & Pelatihan -->
                    <li class="submenu-item" data-submenu="pendidikan">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('pendidikan', event)">
                            <span>Pendidikan & Pelatihan</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-pendidikan">
                            <li class="submenu-item">
                                <a href="{{ route('marbot.pendidikan.index') }}" class="submenu-link {{ request()->routeIs('marbot.pendidikan.*') ? 'active' : '' }}">
                                    <span>Riwayat Pendidikan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.seminar.index') }}" class="submenu-link {{ request()->routeIs('marbot.seminar.*') ? 'active' : '' }}">
                                    <span>Seminar/Pelatihan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.bahasa.index') }}" class="submenu-link {{ request()->routeIs('marbot.bahasa.*') ? 'active' : '' }}">
                                    <span>Kemampuan Bahasa</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Penghargaan & Sanksi -->
                    <li class="submenu-item" data-submenu="penghargaan-sanksi">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('penghargaan-sanksi', event)">
                            <span>Penghargaan & Sanksi</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-penghargaan-sanksi">
                            <li class="submenu-item">
                                <a href="{{ route('marbot.penghargaan.index') }}" class="submenu-link {{ request()->routeIs('marbot.penghargaan.*') ? 'active' : '' }}">
                                    <span>Penghargaan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.pelanggaran.index') }}" class="submenu-link {{ request()->routeIs('marbot.pelanggaran.*') ? 'active' : '' }}">
                                    <span>Pelanggaran</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Master Data -->
                    <li class="submenu-item" data-submenu="master-marbot">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('master-marbot', event)">
                            <span>Master Data</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-master-marbot">
                            <li class="submenu-item">
                                <a href="{{ route('marbot.kategori-jabatan.index') }}" class="submenu-link {{ request()->routeIs('marbot.kategori-jabatan.*') ? 'active' : '' }}">
                                    <span>Kategori Jabatan</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('marbot.kategori-eselon.index') }}" class="submenu-link {{ request()->routeIs('marbot.kategori-eselon.*') ? 'active' : '' }}">
                                    <span>Kategori Eselon</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <!-- Front Office -->
            <li class="menu-item" data-menu="front-office">
                <div class="menu-link" onclick="toggleSubmenu('front-office')">
                    <i class="fas fa-building"></i>
                    <span>Front Office</span>
                    <i class="fas fa-chevron-right dropdown-arrow"></i>
                </div>
                <ul class="submenu" id="submenu-front-office">
                    <!-- Persuratan Submenu -->
                    <li class="submenu-item" data-submenu="persuratan">
                        <div class="submenu-link" onclick="toggleNestedSubmenu('persuratan', event)">
                            <span>Persuratan</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="submenu" id="submenu-persuratan">
                            <li class="submenu-item">
                                <a href="{{ route('asal-surat.index') }}" class="submenu-link {{ request()->routeIs('asal-surat.*') ? 'active' : '' }}">
                                    <span>Input Asal Surat</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('kategori-surat.index') }}" class="submenu-link {{ request()->routeIs('kategori-surat.*') ? 'active' : '' }}">
                                    <span>Input Kategori Surat</span>
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ route('surat.index') }}" class="submenu-link {{ request()->routeIs('surat.*') ? 'active' : '' }}">
                                    <span>Transaksi Persuratan</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <!-- Presensi -->
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fas fa-clock"></i>
                    <span>Presensi</span>
                </a>
            </li>

            <div class="menu-divider"></div>

            <!-- Pengaturan -->
            <li class="menu-item" data-menu="pengaturan">
                <div class="menu-link" onclick="toggleSubmenu('pengaturan')">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                    <i class="fas fa-chevron-right dropdown-arrow"></i>
                </div>
                <ul class="submenu" id="submenu-pengaturan">
                    <li class="submenu-item">
                        <a href="{{ route('pengaturan.activity-logs.index') }}" class="submenu-link {{ request()->routeIs('pengaturan.activity-logs.*') ? 'active' : '' }}">
                            <span>Activity Logs</span>
                        </a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('pengaturan.backup.index') }}" class="submenu-link {{ request()->routeIs('pengaturan.backup.*') ? 'active' : '' }}">
                            <span>Backup</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </aside>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Topbar -->
        <nav class="topbar">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="breadcrumb-container">
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="topbar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>

                <div class="dropdown">
                    <div class="user-menu" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->nama_user, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ Auth::user()->nama_user }}</span>
                            <span class="user-role">{{ Auth::user()->level == 1 ? 'Admin' : 'User' }}</span>
                        </div>
                        <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: #95a5a6;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px;">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Pengaturan</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleBtn = document.getElementById('toggleSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        // Toggle sidebar
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed'));
            } else {
                sidebar.classList.toggle('mobile-open');
                overlay.classList.toggle('active');
            }
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        });

        // Restore sidebar state
        if (window.innerWidth > 768) {
            const collapsed = localStorage.getItem('sidebarState') === 'true';
            if (collapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }
        }

        // Handle resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
            }
        });

        // Toggle main submenu (level 1)
        function toggleSubmenu(menuId) {
            const submenu = document.getElementById('submenu-' + menuId);
            const menuItem = submenu.closest('.menu-item');
            const menuLink = menuItem.querySelector('.menu-link');
            const arrow = menuLink.querySelector('.dropdown-arrow');
            const isOpen = submenu.classList.contains('show');

            // Close other main submenus
            document.querySelectorAll('.menu-item > .submenu.show').forEach(otherSubmenu => {
                if (otherSubmenu.id !== 'submenu-' + menuId) {
                    otherSubmenu.classList.remove('show');
                    const otherMenuItem = otherSubmenu.closest('.menu-item');
                    const otherMenuLink = otherMenuItem.querySelector('.menu-link');
                    otherMenuLink.classList.remove('expanded');
                    const otherArrow = otherMenuLink.querySelector('.dropdown-arrow');
                    if (otherArrow) otherArrow.style.transform = '';
                }
            });

            // Toggle current submenu
            if (isOpen) {
                submenu.classList.remove('show');
                menuLink.classList.remove('expanded');
                if (arrow) arrow.style.transform = '';
            } else {
                submenu.classList.add('show');
                menuLink.classList.add('expanded');
                if (arrow) arrow.style.transform = 'rotate(90deg)';
            }
        }

        // Toggle nested submenu (level 2)
        function toggleNestedSubmenu(submenuId, event) {
            event.stopPropagation();

            const submenu = document.getElementById('submenu-' + submenuId);
            const parentLink = submenu.previousElementSibling;
            const arrow = parentLink.querySelector('.dropdown-arrow');
            const isOpen = submenu.classList.contains('show');

            if (isOpen) {
                submenu.classList.remove('show');
                parentLink.classList.remove('expanded');
                if (arrow) arrow.style.transform = '';
            } else {
                submenu.classList.add('show');
                parentLink.classList.add('expanded');
                if (arrow) arrow.style.transform = 'rotate(180deg)';
            }
        }

        // Auto-expand menus on page load based on active state
        document.addEventListener('DOMContentLoaded', function() {
            // Find all active submenu links
            const activeLinks = document.querySelectorAll('.submenu-link.active');

            activeLinks.forEach(activeLink => {
                // Expand all parent submenus
                let parentSubmenu = activeLink.closest('.submenu');

                while (parentSubmenu) {
                    parentSubmenu.classList.add('show');

                    // Find the trigger element and update its state
                    const triggerElement = parentSubmenu.previousElementSibling;
                    if (triggerElement) {
                        triggerElement.classList.add('expanded');
                        const arrow = triggerElement.querySelector('.dropdown-arrow');
                        if (arrow) {
                            // Check if it's a main menu or nested
                            if (triggerElement.classList.contains('menu-link')) {
                                arrow.style.transform = 'rotate(90deg)';
                            } else {
                                arrow.style.transform = 'rotate(180deg)';
                            }
                        }
                    }

                    // Move up to next parent submenu
                    const parentMenuItem = parentSubmenu.closest('.menu-item, .submenu-item');
                    if (parentMenuItem) {
                        parentSubmenu = parentMenuItem.closest('.submenu');
                    } else {
                        break;
                    }
                }
            });
        });

        // Auto hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>

</html>