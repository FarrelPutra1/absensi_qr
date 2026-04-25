<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Presensi | SMK 11 Malang</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #6366f1;
            --sidebar-width: 280px;
            --sidebar-bg: rgba(15, 23, 42, 0.85);
            --transition-fluid: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                                 opacity 0.4s ease,
                                 left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --border: rgba(255, 255, 255, 0.08);
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background-color: #0f172a; 
            color: #f1f5f9; 
            min-height: 100vh; 
            display: flex; 
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: ""; position: fixed; inset: 0;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.1), transparent),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1920');
            background-size: cover; background-position: center; z-index: -1;
            filter: blur(8px) brightness(0.4); transform: scale(1.05);
        }

        /* ================= TOGGLE BUTTON (OPTIMIZED) ================= */
        .btn-toggle-nav {
            position: fixed; top: 20px; left: 20px; z-index: 1100;
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 42px; height: 42px; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: var(--transition-fluid);
            will-change: left;
        }

        .hamburger-icon { position: relative; width: 18px; height: 2px; background: white; transition: 0.3s; }
        .hamburger-icon::before, .hamburger-icon::after { content: ""; position: absolute; left: 0; width: 100%; height: 2px; background: white; transition: 0.3s; }
        .hamburger-icon::before { top: -6px; }
        .hamburger-icon::after { bottom: -6px; }

        .btn-toggle-nav.active .hamburger-icon { background: transparent; }
        .btn-toggle-nav.active .hamburger-icon::before { transform: translateY(6px) rotate(45deg); }
        .btn-toggle-nav.active .hamburger-icon::after { transform: translateY(-6px) rotate(-45deg); }
        .btn-toggle-nav.active { left: calc(var(--sidebar-width) - 55px); background: var(--primary); }

        /* ================= SIDEBAR STYLE ================= */
        .sidebar {
            width: var(--sidebar-width); background: var(--sidebar-bg);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            height: 100vh; position: fixed; top: 0; left: 0; z-index: 1050;
            border-right: 1px solid var(--border);
            padding: 80px 20px 30px 20px; display: flex; flex-direction: column;
            transition: var(--transition-fluid); 
            transform: translateX(-105%); 
            opacity: 0;
            will-change: transform, opacity;
            backface-visibility: hidden;
        }

        .sidebar.show { transform: translateX(0); opacity: 1; }

        .sidebar-header { display: flex; align-items: center; gap: 12px; margin-bottom: 35px; padding: 0 10px; }
        .logo-box { background: var(--primary); width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: white; }
        .brand-name { font-size: 16px; font-weight: 800; color: white; }

        .nav-menu { flex-grow: 1; overflow-y: auto; scrollbar-width: none; }
        .nav-menu::-webkit-scrollbar { display: none; }

        .nav-link {
            display: flex; align-items: center; gap: 12px; padding: 12px 16px;
            color: var(--text-muted); text-decoration: none; border-radius: 14px;
            font-size: 14px; font-weight: 600; transition: 0.2s; margin-bottom: 4px;
            will-change: transform;
        }

        .nav-link:hover { background: rgba(255, 255, 255, 0.05); color: white; transform: translateX(5px); }
        .nav-link.active { background: var(--primary); color: white; box-shadow: 0 8px 16px -4px rgba(99, 102, 241, 0.4); }

        /* ================= FOOTER & PROFILE SECTION ================= */
        .sidebar-footer { margin-top: auto; padding-top: 20px; border-top: 1px solid var(--border); }
        .profile-card {
            display: flex; align-items: center; gap: 12px; padding: 12px;
            background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border);
            border-radius: 18px; text-decoration: none; margin-bottom: 12px;
            transition: 0.3s; overflow: hidden;
        }
        .profile-card img { width: 42px; height: 42px; border-radius: 12px; object-fit: cover; border: 2px solid var(--primary); flex-shrink: 0; }
        .profile-info { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
        .profile-info strong { font-size: 14px; color: white; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .profile-info span { font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; }
        
        .btn-logout {
            width: 100%; padding: 12px; background: rgba(248, 113, 113, 0.05);
            color: #f87171; border: 1px solid rgba(248, 113, 113, 0.1);
            border-radius: 14px; text-decoration: none; display: flex;
            align-items: center; justify-content: center; gap: 8px;
            font-size: 13px; font-weight: 700; transition: 0.3s;
        }
        .btn-logout:hover { background: #ef4444; color: white; }

        /* ================= CONTENT ================= */
        .main-content { 
            flex-grow: 1; 
            padding: 40px; 
            transition: padding 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            width: 100%; 
            will-change: padding;
        }

        @media (min-width: 1024px) {
            .main-content.pushed { padding-left: calc(var(--sidebar-width) + 40px); }
            .btn-toggle-nav.active { left: calc(var(--sidebar-width) - 21px); }
        }

        @media (max-width: 1023px) {
            .main-content.pushed { filter: blur(2px); opacity: 0.7; }
        }

        .sidebar-overlay { 
            position: fixed; inset: 0; background: rgba(0, 0, 0, 0.4); 
            backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);
            z-index: 1040; opacity: 0; pointer-events: none; transition: 0.3s; 
        }
        .sidebar-overlay.active { opacity: 1; pointer-events: auto; }

    </style>
</head>
<body>

    <button class="btn-toggle-nav" id="btnToggle">
        <div class="hamburger-icon"></div>
    </button>

    <div class="sidebar-overlay" id="overlay"></div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">11</div>
            <span class="brand-name">SMK 11 Malang</span>
        </div>

        <div class="nav-menu">
            <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" size="18"></i> <span>Dashboard</span>
            </a>
            
            @if(session('role') == 'admin')
                <a href="/tambah-siswa" class="nav-link {{ request()->is('tambah-siswa') ? 'active' : '' }}">
                    <i data-lucide="users" size="18"></i> <span>Tambah Siswa</span>
                </a>
                <a href="/admin/izin" class="nav-link {{ request()->is('admin/izin') ? 'active' : '' }}">
                    <i data-lucide="clipboard-check" size="18"></i> <span>Laporan Izin</span>
                </a>
                <a href="/admin/laporan" class="nav-link {{ request()->is('admin/laporan') ? 'active' : '' }}">
                    <i data-lucide="file-bar-chart" size="18"></i> <span>Laporan Harian</span>
                </a>
                <a href="/qr-siswa" class="nav-link {{ request()->is('qr-siswa') ? 'active' : '' }}">
                    <i data-lucide="qr-code" size="18"></i> <span>QR Code Siswa</span>
                </a>
            @endif

            <a href="/scan" class="nav-link {{ request()->is('scan') ? 'active' : '' }}">
                <i data-lucide="maximize" size="18"></i> <span>Scan Kamera</span>
            </a>

            @if(session('role') != 'admin')
                <a href="/siswa/izin" class="nav-link {{ request()->is('siswa/izin') ? 'active' : '' }}">
                    <i data-lucide="mail" size="18"></i> <span>Ajukan Izin</span>
                </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <a href="/profile" class="profile-card">
                <img src="{{ session('foto') ? asset('foto/' . session('foto')) . '?' . time() : asset('foto/default.jpg') }}" alt="Profile">
                <div class="profile-info">
                    <strong>{{ session('nama') ?? 'Administrator' }}</strong>
                    <span>{{ strtoupper(session('role')) ?? 'ADMIN' }}</span>
                </div>
            </a>
            <a href="/logout" class="btn-logout">
                <i data-lucide="log-out" size="18"></i> <span>Keluar</span>
            </a>
        </div>
    </nav>

    <main class="main-content" id="mainContent">
        @yield('content')
    </main>

    <script>
        lucide.createIcons();

        const btnToggle = document.getElementById('btnToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const overlay = document.getElementById('overlay');

        function toggleNavbar() {
            window.requestAnimationFrame(() => {
                sidebar.classList.toggle('show');
                mainContent.classList.toggle('pushed');
                btnToggle.classList.toggle('active');
                overlay.classList.toggle('active');
            });
        }

        btnToggle.addEventListener('click', toggleNavbar);
        overlay.addEventListener('click', toggleNavbar);
    </script>
</body>
</html>