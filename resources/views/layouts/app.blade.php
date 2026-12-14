
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — NovexaCloud</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --navy: #0f172a;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e8edf4;
            --canvas: #f8fafc;
            --white: #ffffff;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--canvas);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* Sidebar */

        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--white);
            border-right: 1px solid var(--border);
            z-index: 1045;
            transition: transform .25s ease;
        }

        .brand-box {
            height: 82px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 21px;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            box-shadow: 0 5px 15px rgba(37, 99, 235, .23);
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: var(--navy);
        }

        .brand-title span {
            color: var(--primary);
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
            letter-spacing: .5px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 24px 16px;
            overflow-y: auto;
        }

        .nav-section-label {
            padding: 0 12px;
            margin: 15px 0 10px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover {
            background: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-link.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
        }

        .format-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 0 10px;
        }

        .format-item {
            padding: 5px 9px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        .storage-pill {
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fafcff;
        }

        .online-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            margin-right: 5px;
        }

        /* Main */

        .app-main-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            min-height: 76px;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .topbar-context {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }

        .topbar-search {
            position: relative;
            width: 100%;
            max-width: 410px;
        }

        .topbar-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .topbar-search .form-control {
            height: 43px;
            padding-left: 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #f8fafc;
            font-size: 12px;
        }

        .topbar-search .form-control:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .topbar-status {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .topbar-status i {
            color: #22c55e;
            font-size: 9px;
        }

        .app-content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        /* Shared UI */

        .saas-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(15,23,42,.025);
        }

        .hover-lift {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(15,23,42,.07);
        }

        .icon-badge {
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 20px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: #bfdbfe;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .form-control,
        .form-select {
            border-radius: 9px;
            border-color: #dbe3ed;
            font-size: 13px;
            padding: 10px 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        /* Mobile */

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.45);
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-main-wrapper {
                margin-left: 0;
            }

            .app-topbar {
                min-height: 68px;
                padding: 12px 16px;
                flex-wrap: wrap;
            }

            .topbar-search {
                max-width: none;
                order: 3;
                flex-basis: 100%;
            }

            .app-content {
                padding: 20px 16px;
            }
        }

        @media (max-width: 575.98px) {
            .topbar-context {
                display: none;
            }

            .topbar-status {
                font-size: 10px;
            }

            .app-content {
                padding: 16px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi Utama">

        <div class="brand-box">
            <div class="brand-logo">
                <i class="bi bi-clouds-fill"></i>
            </div>

            <div>
                <div class="brand-title">Novexa<span>Cloud</span></div>
                <div class="brand-subtitle">YOUR DIGITAL STORAGE</div>
            </div>
        </div>

        <nav class="sidebar-nav">

            <div class="nav-section-label">Workspace</div>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('buckets.index') }}"
               class="sidebar-link {{ request()->routeIs('buckets.*', 'folders.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i>
                <span>My Buckets</span>
            </a>

            <a href="{{ route('search.index') }}"
               class="sidebar-link {{ request()->routeIs('search.*') ? 'active' : '' }}">
                <i class="bi bi-search"></i>
                <span>File Search</span>
            </a>

            <div class="nav-section-label">Supported Formats</div>

            <div class="format-list">
                <span class="format-item">PDF</span>
                <span class="format-item">DOCX</span>
                <span class="format-item">XLSX</span>
                <span class="format-item">JPG</span>
                <span class="format-item">JPEG</span>
            </div>

        </nav>

        <div class="sidebar-footer">
            <div class="storage-pill">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-bold text-dark">
                        <i class="bi bi-cloud-check text-primary me-1"></i>
                        Cloud Status
                    </span>

                    <span class="small text-success fw-semibold">
                        <span class="online-dot"></span>Online
                    </span>
                </div>

                <div class="text-secondary" style="font-size:11px;">
                    Your files, securely organized.
                </div>
            </div>
        </div>

    </aside>

    <div class="app-main-wrapper">

        <header class="app-topbar">

            <div class="d-flex align-items-center gap-3">
                <button type="button"
                        class="btn btn-light border d-lg-none"
                        id="sidebarToggleBtn"
                        aria-label="Buka Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <span class="topbar-context">
                    @yield('page_context', 'Your personal cloud workspace')
                </span>
            </div>

            <form action="{{ route('search.index') }}"
                  method="GET"
                  class="topbar-search">

                <i class="bi bi-search search-icon"></i>

                <input type="search"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control"
                       placeholder="Search your files and folders..."
                       aria-label="Cari file">
            </form>

            <div class="topbar-status">
                <i class="bi bi-circle-fill"></i>
                Cloud Connected
            </div>

        </header>

        <main class="app-content">
            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');

            function openSidebar() {
                sidebar?.classList.add('show');
                backdrop?.classList.add('show');
            }

            function closeSidebar() {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
            }

            toggleBtn?.addEventListener('click', function () {
                if (sidebar?.classList.contains('show')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>

    @stack('scripts')

</body>
</html>
