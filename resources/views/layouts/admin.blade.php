<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZulfiEka Collection | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=Barlow+Condensed:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-deep:    #061f10;
            --green-forest:  #15803d;
            --green-mid:     #1a9e4e;
            --green-light:   #22c55e;
            --green-pale:    #f0fdf4;
            --gold:          #d4af37;
            --gold-light:    #e8cc6a;
            --gold-dark:     #a8891f;
            --white:         #ffffff;
            --off-white:     #f8fafc;
            --gray-100:      #f1f5f9;
            --gray-400:      #94a3b8;
            --gray-600:      #475569;
            --dark:          #0f172a;

            --font-display:  'Bebas Neue', sans-serif;
            --font-label:    'Barlow Condensed', sans-serif;
            --font-body:     'Inter', sans-serif;

            --ease-out:      cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background: var(--off-white);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #334155;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ============================================
           TOP STRIP
           ============================================ */
        .top-strip {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, var(--green-deep) 0%, var(--gold) 50%, var(--green-forest) 100%);
            position: fixed;
            top: 0;
            z-index: 1040;
        }

        /* ============================================
           SIDEBAR
           ============================================ */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--green-deep) 0%, #0a1f14 100%);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: transform 0.3s var(--ease-out);
            z-index: 1030;
            border-right: 1px solid rgba(212, 175, 55, 0.15);
            padding-top: 4px;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
        }

        .sidebar.hide {
            transform: translateX(-100%);
        }

        /* Sidebar Header */
        .sidebar-header {
            padding: 28px 24px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
        }

        .sidebar-logo {
            font-family: var(--font-display);
            font-size: 2rem;
            letter-spacing: 3px;
            color: var(--white);
            text-decoration: none;
            display: block;
            line-height: 1;
        }

        .sidebar-logo span {
            color: var(--gold);
        }

        .sidebar-badge {
            font-family: var(--font-label);
            font-size: 0.7rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: rgba(212, 175, 55, 0.65);
            display: block;
            margin-top: 6px;
            font-weight: 600;
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            padding: 16px 0;
            flex: 1;
        }

        .sidebar-nav .nav-label {
            font-family: var(--font-label);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: rgba(255, 255, 255, 0.3);
            padding: 14px 22px 6px;
            font-weight: 600;
        }

        .sidebar-nav .nav-link {
            font-family: var(--font-body);
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 22px;
            margin: 2px 12px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            border-radius: 0 10px 10px 0;
            letter-spacing: 0.3px;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
            border-left-color: rgba(212, 175, 55, 0.5);
        }

        .sidebar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            border-left-color: var(--gold);
            font-weight: 600;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.15rem;
            width: 24px;
            text-align: center;
            color: var(--gold);
            flex-shrink: 0;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .sidebar-footer .user-avatar {
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--gold);
            flex-shrink: 0;
            font-size: 0.9rem;
            font-family: var(--font-body);
        }

        .sidebar-footer .user-name {
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--white);
            letter-spacing: 0.2px;
        }

        .sidebar-footer .user-role {
            font-family: var(--font-label);
            font-size: 0.68rem;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .btn-logout {
            font-family: var(--font-label);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px;
            background: rgba(239, 68, 68, 0.08);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.18);
            border-color: rgba(239, 68, 68, 0.35);
            color: #fecaca;
        }

        /* ============================================
           OVERLAY
           ============================================ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(6, 31, 16, 0.4);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 1025;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ============================================
           MAIN CONTENT
           ============================================ */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s var(--ease-out);
            padding-top: 4px;
        }

        .main-content.full {
            margin-left: 0;
        }

        /* ============================================
           TOPBAR
           ============================================ */
        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 14px 36px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 20px;
            position: sticky;
            top: 4px;
            z-index: 1020;
        }

        /* Tombol Hamburger */
        .btn-toggle-sidebar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: transparent;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
            flex-shrink: 0;
        }

        .btn-toggle-sidebar:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
        }

        .hamburger-icon {
            display: flex;
            flex-direction: column;
            gap: 5px;
            width: 20px;
            height: 16px;
            justify-content: center;
            align-items: center;
        }

        .hamburger-icon span {
            display: block;
            width: 20px;
            height: 2px;
            background: #4b5563;
            border-radius: 2px;
            transition: all 0.3s var(--ease-out);
        }

        .topbar-brand {
            font-family: var(--font-display);
            font-size: 1.3rem;
            color: var(--green-deep);
            letter-spacing: 2px;
            text-decoration: none;
            display: none;
        }

        .topbar-brand span { color: var(--gold); }

        .topbar-title {
            font-family: var(--font-label);
            font-size: 0.85rem;
            color: #6b7280;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
            margin: 0;
        }

        .topbar-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-actions .btn-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #6b7280;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .topbar-actions .btn-icon:hover {
            background: #f3f4f6;
            color: #111827;
        }

        /* Content Area */
        .content-area {
            padding: 32px 36px;
            flex: 1;
        }

        /* Footer */
        .footer-admin {
            background: var(--white);
            padding: 16px 36px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 0.8rem;
            color: #9ca3af;
            margin-top: auto;
            font-family: var(--font-body);
        }

        .footer-admin .brand {
            font-family: var(--font-display);
            font-weight: 400;
            color: #374151;
            letter-spacing: 1.5px;
            font-size: 1.1rem;
        }

        .footer-admin .brand span { color: var(--gold); }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 15px 0 40px rgba(0, 0, 0, 0.2); }
            .main-content { margin-left: 0; }
            .topbar { padding: 12px 18px; gap: 14px; }
            .topbar-brand { display: inline; }
            .content-area { padding: 20px 16px; }
            .footer-admin { padding: 14px 18px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="top-strip"></div>

    <div class="layout-wrapper">

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="/dashboard" class="sidebar-logo">
                    ZULFIEKA <span>COLLECTION</span>
                </a>
                <span class="sidebar-badge">Admin Panel</span>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Menu Utama</div>
                
                <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <a href="/orders" class="nav-link {{ request()->is('orders*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Pesanan
                </a>

                <div class="nav-label">Manajemen Produk</div>
                
                <a href="/kategori" class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i> Kategori
                </a>
                
                <a href="/produk" class="nav-link {{ request()->is('produk*') ? 'active' : '' }}">
                    <i class="bi bi-tag"></i> Data Produk
                </a>
                
                <a href="/varian-produk" class="nav-link {{ request()->is('varian-produk*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Varian Produk
                </a>

                <div class="nav-label">Stok & Log</div>
                
                <a href="/barang-masuk" class="nav-link {{ request()->is('barang-masuk*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
                </a>
                
                <a href="/barang-keluar" class="nav-link {{ request()->is('barang-keluar*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-up"></i> Barang Keluar
                </a>
                
                <a href="/riwayat-barang-masuk" class="nav-link {{ request()->is('riwayat-barang-masuk*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Masuk
                </a>
                
                <a href="/riwayat-barang-keluar" class="nav-link {{ request()->is('riwayat-barang-keluar*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Keluar
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- OVERLAY --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- MAIN CONTENT --}}
        <div class="main-content" id="mainContent">
            
            {{-- TOPBAR --}}
            <div class="topbar">
                <button class="btn-toggle-sidebar" id="btnToggleSidebar" title="Toggle Menu">
                    <div class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>

                <span class="topbar-brand d-md-none">
                    ZULFIEKA <span>COLLECTION</span>
                </span>

                <h5 class="topbar-title d-none d-md-block">Sistem Manajemen Stok</h5>

                <div class="topbar-actions">
                    <a href="/" class="btn-icon" title="Lihat Website" target="_blank">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="/orders" class="btn-icon" title="Pesanan">
                        <i class="bi bi-bell"></i>
                    </a>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="content-area">
                @yield('content')
            </div>

            {{-- FOOTER --}}
            <footer class="footer-admin">
                <span class="brand">ZULFIEKA <span>COLLECTION</span></span>
                <span class="mx-2">|</span> Control Panel &copy; {{ date('Y') }}
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const btnToggle = document.getElementById('btnToggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const mainContent = document.getElementById('mainContent');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        function toggleSidebar() {
            if (window.innerWidth <= 992) {
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            } else {
                sidebar.classList.toggle('hide');
                mainContent.classList.toggle('full');
            }
        }

        btnToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 992) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>