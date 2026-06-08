<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Siseru FT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-light: #EFF6FF;
            --sidebar-bg: #0F172A;
            --sidebar-w: 250px;
            --border: #E2E8F0;
            --surface: #F8FAFC;
            --text-muted: #64748B;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--surface); }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0;
            overflow-y: auto;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.1rem;
        }
        .sidebar-brand span {
            font-size: 1.2rem; font-weight: 800;
            color: #fff;
        }
        .sidebar-brand small {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.4);
            display: block;
            margin-top: -4px;
        }

        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }
        .sidebar-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.3);
            padding: 0.75rem 0.75rem 0.35rem;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 0.65rem 0.875rem;
            border-radius: 8px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.9);
        }
        .sidebar-link.active {
            background: var(--primary);
            color: #fff;
        }
        .sidebar-link i { font-size: 1rem; width: 18px; }

        .sidebar-user {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-user .user-name { color: #fff; font-weight: 700; font-size: 0.875rem; }
        .sidebar-user .user-role { color: rgba(255,255,255,0.4); font-size: 0.75rem; }

        /* Admin main area */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.875rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .admin-content { padding: 1.5rem; flex: 1; }

        /* Cards */
        .card { border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .card-header { background: #fff; border-bottom: 1px solid var(--border); border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; font-weight: 700; }

        /* Stat cards */
        .stat-card { border-radius: 12px; padding: 1.25rem; border: 1px solid var(--border); background: #fff; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }

        /* Buttons & Forms */
        .btn { border-radius: 8px; font-weight: 600; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid var(--border); }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .badge { border-radius: 6px; font-weight: 600; padding: 0.4em 0.7em; }
        .alert { border-radius: 10px; border: none; }

        /* Table */
        .table th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); font-weight: 700; }
        .table td { vertical-align: middle; }

        /* Mobile sidebar */
        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .sidebar-overlay { display: block; }
        }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1039; }

        .fade-in { animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-building"></i></div>
        <div>
            <span>Siseru FT</span>
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-section-label mt-2">Manajemen</div>

        <a href="{{ route('admin.rooms.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Ruangan
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Peminjaman
            @php $pending = \App\Models\Booking::where('status','pending')->count(); @endphp
            @if($pending > 0)
                <span class="badge bg-warning text-dark ms-auto">{{ $pending }}</span>
            @endif
        </a>

        <div class="sidebar-section-label mt-2">Navigasi</div>

        <a href="{{ route('rooms.index') }}" class="sidebar-link" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Situs
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.8rem;flex-shrink:0;">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">Administrator</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-decoration-none" title="Keluar"
                        style="color:rgba(255,255,255,0.4);">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Main Area -->
<div class="admin-main">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light border d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h6 class="mb-0 fw-700">@yield('page-title', 'Dashboard')</h6>
                <small class="text-muted">@yield('page-subtitle', 'Selamat datang di panel admin')</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.bookings.index') }}?status=pending" class="btn btn-warning btn-sm position-relative">
                <i class="bi bi-bell"></i>
                @if($pending > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">{{ $pending }}</span>
                @endif
            </a>
        </div>
    </div>

    <div class="admin-content fade-in">
        @if(session('success') || session('error'))
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').style.display =
        document.getElementById('adminSidebar').classList.contains('show') ? 'block' : 'none';
}
function closeSidebar() {
    document.getElementById('adminSidebar').classList.remove('show');
    document.getElementById('sidebarOverlay').style.display = 'none';
}
</script>
@stack('scripts')
</body>
</html>
