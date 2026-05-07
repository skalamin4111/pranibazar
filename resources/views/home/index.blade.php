@extends('layouts.app')
@section('title', 'Home')
@section('meta_description', "PraniBazar – Bangladesh's best Qurbani animal marketplace. Find Cow, Goat, Sheep & Camel listings near you.")

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-5 fw-bold mb-3">{!! __('messages.hero_title') !!}</h1>
                <p class="lead opacity-90 mb-4">{{ __('messages.hero_subtitle') }}</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('search') }}" class="btn btn-light btn-lg fw-semibold px-4">
                        <i class="bi bi-search me-2"></i>{{ __('messages.browse_animals') }}
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-lg fw-semibold px-4">
                        <i class="bi bi-plus-lg me-2"></i>{{ __('messages.post_free_ad') }}
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="search-box">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="input-group input-group-lg mb-3">
                            <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="{{ __('messages.search_placeholder') }}" value="{{ request('q') }}">
                            <button class="btn btn-warning fw-semibold px-4" type="submit">
                                <i class="bi bi-search"></i> {{ __('messages.search') }}
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <select name="category" class="form-select border-0">
                                    <option value="">{{ __('messages.all_categories') }}</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}">{{ $cat->icon }} {{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control border-0" min="0" step="500" placeholder="{{ __('messages.min_price') }}" value="{{ request('min_price') }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control border-0" min="0" step="500" placeholder="{{ __('messages.max_price') }}" value="{{ request('max_price') }}">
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
                <span class="icon">🌐</span> {{ __('messages.all_animals') }}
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
            <h2 class="section-title mb-0">{{ __('messages.latest_listings') }}</h2>
            <a href="{{ route('search') }}" class="btn btn-outline-primary btn-sm">{{ __('messages.view_all') }} <i class="bi bi-arrow-right"></i></a>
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
            <p class="mt-3">{{ __('messages.no_listings') }} <a href="{{ route('register') }}">{{ __('messages.post_first') }}</a></p>
        </div>
        @endif
    </div>
</section>

<!-- Why PraniBazar -->
<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="section-title d-inline-block mb-5">{{ __('messages.why_pranibazar') }}</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🆓</div>
                    <h5 class="fw-bold">{{ __('messages.free_posting') }}</h5>
                    <p class="text-muted small">{{ __('messages.free_posting_desc') }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🔒</div>
                    <h5 class="fw-bold">{{ __('messages.verified_listings') }}</h5>
                    <p class="text-muted small">{{ __('messages.verified_listings_desc') }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">📱</div>
                    <h5 class="fw-bold">{{ __('messages.whatsapp_contact') }}</h5>
                    <p class="text-muted small">{{ __('messages.whatsapp_contact_desc') }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="display-4 mb-3">🇧🇩</div>
                    <h5 class="fw-bold">{{ __('messages.dumuria_focused') }}</h5>
                    <p class="text-muted small">{{ __('messages.dumuria_focused_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
