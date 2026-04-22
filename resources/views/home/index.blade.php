@extends('layouts.app')
@section('title', 'Home')
@section('meta_description', "QurbaniPosu – Bangladesh's best Qurbani animal marketplace. Find Cow, Goat, Sheep & Camel listings near you.")

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-5 fw-bold mb-3">Find Your Perfect<br>Qurbani Animal 🐄</h1>
                <p class="lead opacity-90 mb-4">Dumuria's most trusted marketplace for Qurbani animals. Local cows, goats, and sheep from verified sellers in your Union.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('search') }}" class="btn btn-light btn-lg fw-semibold px-4">
                        <i class="bi bi-search me-2"></i>Browse Animals
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-lg fw-semibold px-4">
                        <i class="bi bi-plus-lg me-2"></i>Post Free Ad
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="search-box">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="input-group input-group-lg mb-3">
                            <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Search animals... (e.g. 'Holstein Cow')" value="{{ request('q') }}">
                            <button class="btn btn-warning fw-semibold px-4" type="submit">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <select name="category" class="form-select border-0">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}">{{ $cat->icon }} {{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="row g-2">
                                    <div class="col-8">
                                        <select name="union" class="form-select border-0">
                                            <option value="">All Unions</option>
                                            @foreach($unions as $u)
                                            <option value="{{ $u }}">{{ $u }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select name="ward" class="form-select border-0">
                                            <option value="">Ward</option>
                                            @foreach($wards as $w)
                                            <option value="{{ $w }}">{{ $w }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Pills -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex gap-2 flex-wrap justify-content-center">
            <a href="{{ route('search') }}" class="category-pill {{ !request('category') && request()->routeIs('search') ? 'active' : '' }}">
                <span class="icon">🌐</span> All Animals
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('category.show', $cat) }}" class="category-pill">
                <span class="icon">{{ $cat->icon }}</span>
                {{ $cat->name }}
                <span class="badge bg-light text-muted ms-1">{{ $cat->animals_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Listings -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Latest Listings</h2>
            <a href="{{ route('search') }}" class="btn btn-outline-primary btn-sm">View All <i class="bi bi-arrow-right"></i></a>
        </div>

        @if($latestAnimals->count())
        <div class="row g-4">
            @foreach($latestAnimals as $animal)
            <div class="col-sm-6 col-lg-4 col-xl-3 fade-in">
                @include('partials.animal-card', ['animal' => $animal])
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $latestAnimals->links() }}
        </div>

        @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox display-3"></i>
            <p class="mt-3">No listings yet. <a href="{{ route('register') }}">Post the first one!</a></p>
        </div>
        @endif
    </div>
</section>

<!-- Why QurbaniPosu -->
<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="section-title d-inline-block mb-5">Why QurbaniPosu?</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🆓</div>
                    <h5 class="fw-bold">100% Free Posting</h5>
                    <p class="text-muted small">Post unlimited listings at no cost</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🔒</div>
                    <h5 class="fw-bold">Verified Listings</h5>
                    <p class="text-muted small">Admin reviewed for your safety</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">📱</div>
                    <h5 class="fw-bold">WhatsApp Contact</h5>
                    <p class="text-muted small">Connect instantly with sellers</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🇧🇩</div>
                    <h5 class="fw-bold">Dumuria Focused</h5>
                    <p class="text-muted small">Every Union and Ward covered</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
