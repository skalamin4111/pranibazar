<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | PraniBazar Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #16a34a;
            --admin-accent: #7c3aed;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
        }

        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .admin-sidebar .sidebar-brand {
            color: #fff;
            font-weight: 800;
            font-size: 1.1rem;
            padding: 1.25rem 1.5rem;
            display: block;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .admin-sidebar .sidebar-brand .badge {
            font-size: .65rem;
            vertical-align: middle;
        }

        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, .7);
            padding: .6rem 1.5rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .88rem;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, .08);
        }

        .admin-sidebar .nav-link.active {
            border-left-color: #a78bfa;
        }

        .admin-sidebar .sidebar-section {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, .35);
            padding: 1rem 1.5rem .3rem;
        }

        .admin-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .8rem 1.5rem;
            margin: -2rem -2rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .06);
        }

        .stat-card {
            border-radius: 14px;
            padding: 1.4rem;
            color: #fff;
        }

        .table th {
            font-size: .82rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            font-weight: 600;
        }

        @media(max-width:991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform .3s ease-in-out;
                box-shadow: 10px 0 15px rgba(0, 0, 0, .1);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-content {
                margin-left: 0;
                padding: 1rem;
            }

            .admin-topbar {
                margin: -1rem -1rem 1rem;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, .5);
                backdrop-filter: blur(2px);
                z-index: 90;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .btn-close-sidebar {
                position: absolute;
                right: 1rem;
                top: 1.25rem;
                color: rgba(255, 255, 255, .6);
                cursor: pointer;
                font-size: 1.25rem;
                display: block !important;
            }
        }

        .btn-close-sidebar {
            display: none;
        }
    </style>
    @stack('styles')
</head>

<body>

    @auth
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    @endauth

    <div class="admin-sidebar" id="adminSidebar">
        <div class="btn-close-sidebar d-lg-none" onclick="toggleSidebar()">
            <i class="bi bi-x-lg"></i>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            🛡️ Admin Panel
            <span class="badge bg-warning text-dark ms-1">PraniBazar</span>
        </a>

        <div class="sidebar-section">{{ __('messages.main') }}</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> {{ __('messages.dashboard') }}
            </a>
        </nav>

        <div class="sidebar-section">{{ __('messages.management') }}</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.animals.index') }}"
                class="nav-link {{ request()->routeIs('admin.animals.*') ? 'active' : '' }}">
                <i class="bi bi-card-list"></i> {{ __('messages.listings') }}
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> {{ __('messages.users') }}
            </a>
            <a href="{{ route('admin.survey_officers.index') }}"
                class="nav-link {{ request()->routeIs('admin.survey_officers.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i> {{ __('messages.survey_officers') }}
            </a>
            <a href="{{ route('admin.categories.index') }}"
                class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> {{ __('messages.categories') }}
            </a>
            <a href="{{ route('farmers.index') }}"
                class="nav-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i> {{ __('messages.farmer_seller') }}
            </a>
            <a href="{{ route('admin.reports.index') }}"
                class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-flag"></i> {{ __('messages.reports') }}
            </a>
        </nav>

        <div class="sidebar-section">{{ __('messages.account') }}</div>
        <nav class="nav flex-column">
            <a href="{{ route('home') }}" class="nav-link"><i class="bi bi-house"></i> {{ __('messages.view_site') }}</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link w-100 text-start bg-transparent border-0 text-danger">
                    <i class="bi bi-box-arrow-right"></i> {{ __('messages.logout') }}
                </button>
            </form>
        </nav>
    </div>

    <div class="admin-content">
        <div class="admin-topbar">
            <button class="btn btn-sm btn-outline-secondary d-lg-none me-3" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="fw-semibold me-auto">@yield('page-title', 'Admin Dashboard')</div>
            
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
                <div class="text-muted small">Welcome, <strong>{{ auth()->user()->name }}</strong></div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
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