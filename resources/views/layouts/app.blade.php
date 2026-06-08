<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Siseru FT') - Sistem Peminjaman Ruangan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-light: #EFF6FF;
            --secondary: #10B981;
            --accent: #F59E0B;
            --danger: #EF4444;
            --dark: #0F172A;
            --surface: #F8FAFC;
            --border: #E2E8F0;
            --text-muted: #64748B;
            --sidebar-w: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--surface); color: var(--dark); }

        /* Navbar */
        .main-navbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 0;
            position: sticky; top: 0; z-index: 1030;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-brand .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 1.1rem;
        }
        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            padding: 0.5rem 0.875rem !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
            background: var(--primary-light);
        }
        .btn-primary-nav {
            background: var(--primary);
            color: #fff !important;
            border-radius: 8px;
            padding: 0.5rem 1.25rem !important;
            font-weight: 600;
        }
        .btn-primary-nav:hover { background: var(--primary-dark); color: #fff !important; }

        /* Main Content */
        .main-content { min-height: calc(100vh - 65px); }

        /* Cards */
        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.25rem;
            font-weight: 700;
        }

        /* Buttons */
        .btn { border-radius: 8px; font-weight: 600; transition: all 0.2s; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-success { background: var(--secondary); border-color: var(--secondary); }
        .btn-sm { border-radius: 6px; }

        /* Badges */
        .badge { border-radius: 6px; font-weight: 600; padding: 0.4em 0.7em; }

        /* Alerts */
        .alert { border-radius: 10px; border: none; }

        /* Room Card */
        .room-card {
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            overflow: hidden;
        }
        .room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(37,99,235,0.12) !important;
        }
        .room-card .room-img {
            height: 160px;
            object-fit: cover;
            width: 100%;
        }
        .room-icon-placeholder {
            height: 160px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem;
        }
        .room-type-classroom { background: linear-gradient(135deg, #dbeafe, #eff6ff); }
        .room-type-lab        { background: linear-gradient(135deg, #d1fae5, #ecfdf5); }
        .room-type-meeting_room{ background: linear-gradient(135deg, #fef3c7, #fffbeb); }
        .room-type-auditorium { background: linear-gradient(135deg, #fce7f3, #fdf2f8); }

        /* Stats card */
        .stat-card {
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid var(--border);
            background: #fff;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* Timeline schedule */
        .schedule-time-slot {
            border-left: 3px solid var(--primary);
            padding-left: 12px;
            margin-bottom: 8px;
        }

        /* Form styling */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 0.6rem 0.875rem;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .form-label { font-weight: 600; font-size: 0.875rem; margin-bottom: 0.35rem; }

        /* Page header */
        .page-header {
            padding: 2rem 0 1.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
            background: #fff;
        }

        /* Footer */
        .main-footer {
            background: var(--dark);
            color: rgba(255,255,255,0.6);
            padding: 1.5rem 0;
            margin-top: 4rem;
            font-size: 0.875rem;
        }
        .main-footer a { color: rgba(255,255,255,0.6); text-decoration: none; }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header { padding: 1.25rem 0 1rem; }
        }

        /* Status colors */
        .text-primary { color: var(--primary) !important; }
        .bg-primary-light { background: var(--primary-light) !important; }

        /* Animation */
        .fade-in { animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    </style>

    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="main-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="brand-icon"><i class="bi bi-building"></i></div>
            Siseru FT
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home', 'rooms.index') ? 'active' : '' }}"
                       href="{{ route('rooms.index') }}">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Ruangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rooms.schedule') ? 'active' : '' }}"
                       href="{{ route('rooms.schedule') }}">
                        <i class="bi bi-calendar3 me-1"></i>Jadwal
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                           href="{{ route('bookings.index') }}">
                            <i class="bi bi-clipboard-check me-1"></i>Peminjaman Saya
                        </a>
                    </li>
                @endauth
                @auth
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-link btn-primary-nav">Daftar</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-light border d-flex align-items-center gap-2 py-2 px-3" data-bs-toggle="dropdown">
                            <div style="width:28px;height:28px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.8rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="d-none d-md-inline fw-600" style="font-weight:600;font-size:0.875rem;">{{ Auth::user()->name }}</span>
                            <i class="bi bi-chevron-down" style="font-size:0.75rem;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm" style="border-radius:10px;min-width:200px;">
                            <li><h6 class="dropdown-header">{{ Auth::user()->email }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('bookings.index') }}">
                                    <i class="bi bi-clipboard-check me-2"></i>Peminjaman Saya
                                </a>
                            </li>
                            @if(Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success') || session('error') || session('warning'))
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endif

{{-- Main Content --}}
<main class="main-content fade-in">
    @yield('content')
</main>

{{-- Footer --}}
<footer class="main-footer">
    <div class="container text-center">
        <p>&copy; {{ date('Y') }} Siseru FT — Sistem Peminjaman Ruangan &amp; Kelas Fakultas Teknik. </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
