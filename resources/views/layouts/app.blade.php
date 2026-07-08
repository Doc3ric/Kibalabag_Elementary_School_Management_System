<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Kibalabag PTA Fee Management</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            /* Indigo */
            --primary-dark: #3730a3;
            --secondary: #0d9488;
            /* Teal */
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active: var(--primary);
            --sidebar-text: #94a3b8;
            --sidebar-text-active: #ffffff;
            --topbar-bg: rgba(255, 255, 255, 0.85);
            --body-bg: #f8fafc;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            --sidebar-width: 280px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            margin: 0;
            min-height: 100vh;
            display: flex;
            color: #1e293b;
        }

        /* ── SIDEBAR ──────────────────────────────────────────────────── */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform .25s ease;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            text-decoration: none;
        }

        .sidebar-brand-icon {
            width: 56px; /* Increased from 44px for better visibility */
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }
        
        .sidebar-brand:hover .sidebar-brand-icon {
            transform: scale(1.05);
        }

        .sidebar-brand-icon img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .sidebar-brand-text .title {
            font-size: .9rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .sidebar-brand-text .sub {
            font-size: .75rem;
            color: var(--sidebar-text);
            font-weight: 500;
        }

        .sidebar-nav {
            padding: 12px 10px;
            flex: 1;
        }

        .nav-section-label {
            font-size: .65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #475569;
            padding: 12px 10px 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .825rem;
            font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-link.active {
            background: var(--sidebar-active);
            color: var(--sidebar-text-active);
        }

        .sidebar-link .bi {
            font-size: 1rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid rgba(255, 255, 255, .07);
            font-size: .75rem;
            color: #475569;
        }

        /* ── MAIN AREA ────────────────────────────────────────────────── */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #topbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .active-year-badge {
            font-size: .7rem;
            background: #eff6ff;
            color: #3b82f6;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 2px 10px;
            font-weight: 600;
        }

        #content {
            flex: 1;
            padding: 28px 28px 40px;
        }

        /* ── CARDS ────────────────────────────────────────────────────── */
        .card {
            border: none;
            box-shadow: var(--card-shadow);
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.08), 0 10px 15px -6px rgba(0, 0, 0, 0.02);
        }

        .card-header {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f1f5f9;
            border-radius: 16px 16px 0 0 !important;
            font-weight: 700;
            font-size: .9rem;
            color: #1e293b;
            padding: 16px 20px;
        }

        .stat-card .card-body {
            padding: 20px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .stat-label {
            font-size: .75rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ── TABLES ───────────────────────────────────────────────────── */
        .table {
            font-size: .825rem;
        }

        .table thead th {
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 10px 14px;
            vertical-align: middle;
            color: #334155;
        }

        .table-hover tbody tr:hover {
            background: #f8fafc;
        }

        /* ── BADGES ───────────────────────────────────────────────────── */
        .badge {
            font-size: .7rem;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 9px;
        }

        .badge-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-partial {
            background: #fef9c3;
            color: #854d0e;
        }

        .badge-unpaid {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-kinder {
            background: #ede9fe;
            color: #6d28d9;
        }

        /* ── FORMS ────────────────────────────────────────────────────── */
        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
        }

        .form-control,
        .form-select {
            font-size: .85rem;
            border-radius: 8px;
            border: 1px solid #d1d5db;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
        }

        /* ── BUTTONS ──────────────────────────────────────────────────── */
        .btn {
            font-size: .85rem;
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: .775rem;
        }

        /* ── ALERTS ───────────────────────────────────────────────────── */
        .alert {
            border-radius: 10px;
            font-size: .825rem;
            border: none;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
        }

        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .alert-warning {
            background: #fef9c3;
            color: #854d0e;
        }

        .alert-info {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* ── SIDEBAR TOGGLE (mobile) ──────────────────────────────────── */
        #sidebarToggle {
            display: none;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main-wrapper {
                margin-left: 0;
            }

            #sidebarToggle {
                display: flex;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .4);
                z-index: 1039;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* ── PRINT ────────────────────────────────────────────────────── */
        @media print {

            #sidebar,
            #topbar,
            .no-print {
                display: none !important;
            }

            #main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ── SIDEBAR ──────────────────────────────────────────────────────────── -->
    <nav id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo"></div>
            <div class="sidebar-brand-text">
                <div class="title">PTA Fee Management</div>
                <div class="sub">{{ config('app.school_name', 'PTA Elementary School') }}</div>
            </div>
        </a>

        <div class="sidebar-nav">
            <div class="nav-section-label">Main</div>

            <a href="{{ route('dashboard') }}"
                class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="{{ route('parents.index') }}"
                class="sidebar-link {{ request()->routeIs('parents.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Parents & Guardians
            </a>

            <a href="{{ route('sections.index') }}"
                class="sidebar-link {{ request()->routeIs('sections.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Sections & Grades
            </a>

            <div class="nav-section-label">Finance</div>

            <a href="{{ route('pta-fees.index') }}"
                class="sidebar-link {{ request()->routeIs('pta-fees.*') ? 'active' : '' }}">
                <i class="bi bi-tag-fill"></i> PTA Fee Setup
            </a>

            <a href="{{ route('payments.index') }}"
                class="sidebar-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i> Payments
            </a>

            <div class="nav-section-label">Reporting</div>

            <a href="{{ route('reports.index') }}"
                class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill"></i> Reports
            </a>

            <div class="nav-section-label">Admin</div>

            <a href="{{ route('school-years.index') }}"
                class="sidebar-link {{ request()->routeIs('school-years.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> School Year
            </a>

            <a href="{{ route('audit-logs.index') }}"
                class="sidebar-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Audit Log
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-slate-400"></i>
                <div>
                    <div style="color:#cbd5e1;font-size:.75rem;font-weight:600;">{{ Auth::user()->name }}</div>
                    <div style="font-size:.65rem;">Administrator</div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ── MAIN WRAPPER ──────────────────────────────────────────────────────── -->
    <div id="main-wrapper">

        <!-- Top bar -->
        <header id="topbar">
            <div class="topbar-left">
                <button id="sidebarToggle" class="btn btn-sm btn-light border" onclick="openSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="page-title mb-0">@yield('page-title', 'Dashboard')</h1>
                @php $activeYear = \App\Models\SchoolYear::getActive(); @endphp
                @if($activeYear)
                    <span class="active-year-badge">SY {{ $activeYear->name }}</span>
                @endif
            </div>
            <div class="topbar-right">
                <form method="POST" action="{{ route('logout') }}" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        <div id="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="text-center py-3 border-top" style="font-size:.75rem;color:#94a3b8; font-weight: 500;">
            PTA Fee Management System &copy; {{ date('Y') }} —
            {{ config('app.school_name', 'Kibalabag Elementary School') }}
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.add('show');
            document.getElementById('sidebarOverlay').classList.add('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
    </script>
    @stack('scripts')
</body>

</html>