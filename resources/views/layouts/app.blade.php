<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'PraniBazar – Bangladesh\'s trusted marketplace for Qurbani animals. Buy and sell Cow, Goat, Sheep, Camel easily.')">
    <title>@yield('title', 'PraniBazar') | Qurbani Animal Marketplace</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #dcfce7;
            --secondary: #f59e0b;
            --dark: #1e293b;
            --gray-soft: #f8fafc;
        }

        body {
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }

        .navbar-brand span { color: var(--secondary); }

        .navbar { background: #fff; box-shadow: 0 1px 10px rgba(0,0,0,.07); }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* Cards */
        .animal-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
        }

        .animal-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,.12);
        }

        .animal-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .badge-category {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: .72rem;
            font-weight: 600;
            padding: .3rem .65rem;
            border-radius: 20px;
        }

        .price-tag {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, #14532d 0%, #16a34a 60%, #22c55e 100%);
            color: white;
            padding: 4rem 0 3rem;
        }

        .hero-section h1 { font-weight: 800; }

        .search-box {
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(8px);
        }

        /* Category Pills */
        .category-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .6rem 1.2rem;
            border-radius: 50px;
            background: #fff;
            border: 2px solid #e2e8f0;
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: .9rem;
            transition: all .2s;
        }

        .category-pill:hover, .category-pill.active {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .category-pill .icon { font-size: 1.3rem; }

        /* Status badges */
        .status-badge.pending  { background:#fef3c7; color:#92400e; }
        .status-badge.approved { background:#dcfce7; color:#166534; }
        .status-badge.rejected { background:#fee2e2; color:#991b1b; }
        .status-badge {
            padding:.25rem .7rem; border-radius:20px;
            font-size:.75rem; font-weight:600; display:inline-block;
        }

        /* Section headings */
        .section-title {
            font-weight: 700;
            font-size: 1.6rem;
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }

        /* Footer */
        footer { background: var(--dark); color: #94a3b8; }
        footer a { color: #94a3b8; text-decoration: none; }
        footer a:hover { color: #fff; }
        footer .footer-brand { color: #fff; font-weight: 700; font-size: 1.3rem; }

        /* Whatsapp button */
        .btn-whatsapp {
            background: #25d366;
            color: #fff;
            border: none;
        }
        .btn-whatsapp:hover { background: #128c7e; color: #fff; }

        /* Image gallery */
        .gallery-main img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 12px;
        }

        .gallery-thumb {
            cursor: pointer;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid transparent;
            transition: border-color .2s;
        }

        .gallery-thumb:hover, .gallery-thumb.active {
            border-color: var(--primary);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeIn .4s ease; }
    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            🐄 Prani<span>Bazar</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">{{ __('messages.home') }}</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">{{ __('messages.animals') }}</a>
                    <ul class="dropdown-menu">
                        @foreach(\App\Models\Category::where('is_active', true)->get() as $cat)
                        <li>
                            <a class="dropdown-item" href="{{ route('category.show', $cat) }}">
                                {{ $cat->icon }} {{ $cat->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('search') }}">{{ __('messages.browse_all') }}</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-translate"></i> {{ app()->getLocale() == 'bn' ? 'বাংলা' : 'English' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item {{ app()->getLocale() == 'bn' ? 'active' : '' }}" href="{{ route('lang.switch', 'bn') }}">বাংলা (Bangla)</a></li>
                        <li><a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">English</a></li>
                    </ul>
                </div>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">{{ __('messages.post_animal') }}</a>
                @else
                    <a href="{{ route('dashboard.animals.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> {{ __('messages.post_animal') }}
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-2"></i>{{ __('messages.dashboard') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard.animals.index') }}"><i class="bi bi-list-ul me-2"></i>{{ __('messages.my_listings') }}</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>{{ __('messages.admin_panel') }}</a></li>
                            @endif
                            @if(auth()->user()->isAdmin() || auth()->user()->isSurveyOfficer())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('farmers.index') }}"><i class="bi bi-people me-2"></i>{{ __('messages.manage_farmers') }}</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>{{ __('messages.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0 py-2 text-center" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 py-2 text-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Main Content -->
@yield('content')

<!-- Footer -->
<footer class="pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-2">🐄 PraniBazar</div>
                <p class="small">Bangladesh's trusted marketplace for Qurbani animals. Buy and sell Cow, Goat, Sheep & Camel safely.</p>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Animals</h6>
                <ul class="list-unstyled small">
                    @foreach(\App\Models\Category::where('is_active', true)->get() as $cat)
                    <li class="mb-1"><a href="{{ route('category.show', $cat) }}">{{ $cat->icon }} {{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('home') }}">Home</a></li>
                    <li class="mb-1"><a href="{{ route('search') }}">Browse Animals</a></li>
                    <li class="mb-1"><a href="{{ route('register') }}">Post Free Ad</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white fw-semibold mb-3">Post Your Animal</h6>
                <p class="small">Join thousands of sellers. Post your Qurbani animal for free!</p>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get Started Free</a>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="row">
            <div class="col-12 text-center small">
                &copy; {{ date('Y') }} PraniBazar. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
