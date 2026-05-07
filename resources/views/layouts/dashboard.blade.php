<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('messages.dashboard')) | PraniBazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #16a34a; --primary-dark: #15803d; --sidebar-width: 250px; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1e293b;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            padding-top: 1rem;
            transition: transform .3s;
        }
        .sidebar-brand {
            color: #fff;
            font-weight: 800;
            font-size: 1.2rem;
            padding: 1rem 1.5rem 1.5rem;
            display: block;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.08);
            margin-bottom: .5rem;
        }
        .sidebar-brand span { color: #f59e0b; }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: .6rem 1.5rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .9rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.07);
        }
        .sidebar .nav-link.active { border-left: 3px solid var(--primary); }
        .main-content { margin-left: var(--sidebar-width); padding: 2rem; min-height: 100vh; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            margin: -2rem -2rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
        .stat-card { border-radius: 12px; color: #fff; padding: 1.25rem; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s ease-in-out; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 1rem; }
            .topbar { margin: -1rem -1rem 1rem; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background: rgba(0,0,0,.5);
                backdrop-filter: blur(2px);
                z-index: 90;
            }
            .sidebar-overlay.show { display: block; }
            .btn-close-sidebar {
                position: absolute;
                right: 1.25rem; top: 1.25rem;
                color: rgba(255,255,255,.6);
                cursor: pointer;
                font-size: 1.25rem;
                display: block !important;
            }
        }
        .btn-close-sidebar { display: none; }
    </style>
    @stack('styles')
</head>
<body>
@auth
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
@endauth

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="btn-close-sidebar d-md-none" onclick="toggleSidebar()">
        <i class="bi bi-x-lg"></i>
    </div>
    <a href="{{ route('home') }}" class="sidebar-brand">🐄 Prani<span>Bazar</span></a>
    <nav class="nav flex-column">
        <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> {{ __('messages.dashboard') }}
        </a>
        <a href="{{ route('dashboard.animals.index') }}" class="nav-link {{ request()->routeIs('dashboard.animals.*') ? 'active' : '' }}">
            <i class="bi bi-list-ul"></i> {{ __('messages.my_listings') }}
        </a>
        <a href="{{ route('dashboard.animals.create') }}" class="nav-link {{ request()->routeIs('dashboard.animals.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i> {{ __('messages.post_animal') }}
        </a>
        @if(auth()->user()->isAdmin() || auth()->user()->isSurveyOfficer())
        <hr class="border-secondary mx-3">
        <a href="{{ route('farmers.index') }}" class="nav-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> {{ __('messages.manage_farmers') }}
        </a>
        @endif
        <hr class="border-secondary mx-3">
        <a href="{{ route('home') }}" class="nav-link"><i class="bi bi-house"></i> {{ __('messages.public_site') }}</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="nav-link w-100 text-start bg-transparent border-0 text-danger">
                <i class="bi bi-box-arrow-right"></i> {{ __('messages.logout') }}
            </button>
        </form>
    </nav>
</div>

<!-- Main -->
<div class="main-content">
    <div class="topbar">
        <button class="btn btn-sm btn-outline-secondary d-md-none me-3" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="fw-semibold text-muted">@yield('page-title', __('messages.dashboard'))</div>
        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-translate"></i> {{ app()->getLocale() == 'bn' ? 'বাংলা' : 'English' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item {{ app()->getLocale() == 'bn' ? 'active' : '' }}" href="{{ route('lang.switch', 'bn') }}">বাংলা (Bangla)</a></li>
                    <li><a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">English</a></li>
                </ul>
            </div>
            <span class="text-muted small">{{ auth()->user()->name }}</span>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (sidebar && overlay) {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }
}
</script>
@stack('scripts')
</body>
</html>
