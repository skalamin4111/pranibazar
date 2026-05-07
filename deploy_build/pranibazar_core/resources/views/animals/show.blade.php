@extends('layouts.app')
@section('title', $animal->title)
@section('meta_description', Str::limit(strip_tags($animal->description), 155))

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('category.show', $animal->category) }}">{{ $animal->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($animal->title, 40) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Left: Image Gallery -->
        <div class="col-lg-7">
            <div class="gallery-main mb-2">
                <img id="mainImage" src="{{ $animal->images->isNotEmpty() ? asset('storage/' . $animal->images->first()->image_path) : 'https://placehold.co/800x450?text=No+Image' }}" alt="{{ $animal->title }}">
            </div>
            @if($animal->images->count() > 1)
            <div class="d-flex gap-2 flex-wrap">
                @foreach($animal->images as $index => $img)
                <img src="{{ asset('storage/' . $img->image_path) }}"
                     class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                     alt="Image {{ $index+1 }}"
                     onclick="switchImage(this, '{{ asset('storage/' . $img->image_path) }}')">
                @endforeach
            </div>
            @endif
        </div>

        <!-- Right: Details -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <span class="badge-category mb-2 d-inline-block">{{ $animal->category->icon }} {{ $animal->category->name }}</span>
                    <h1 class="h3 fw-bold mb-1">{{ $animal->title }}</h1>

                    @if($animal->location)
                    <p class="text-muted mb-3"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $animal->location->union_name }}, Ward {{ $animal->location->ward }}</p>
                    @endif

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="price-tag fs-3">{{ $animal->formatted_price }}</div>
                        <span class="text-muted small"><i class="bi bi-eye"></i> {{ $animal->views }} views</span>
                    </div>

                    <!-- Details Table -->
                    <table class="table table-sm table-bordered mb-4">
                        <tbody>
                            @if($animal->breed)
                            <tr><th width="40%">Breed</th><td>{{ $animal->breed }}</td></tr>
                            @endif
                            <tr><th>Age</th><td>{{ $animal->age_string ?: 'N/A' }}</td></tr>
                            @if($animal->weight_kg)
                            <tr><th>Weight</th><td>{{ $animal->weight_kg }} kg</td></tr>
                            @endif
                            <tr><th>Seller</th><td>{{ $animal->user->name }}</td></tr>
                            <tr><th>Posted</th><td>{{ $animal->created_at->diffForHumans() }}</td></tr>
                        </tbody>
                    </table>

                    @if($animal->size || $animal->body_color || $animal->health_condition)
                    <div class="assessment-box mb-4 p-3 bg-light border rounded-3">
                        <h6 class="fw-bold mb-2 text-primary small text-uppercase">
                            <i class="bi bi-shield-check me-1"></i> Officer Assessment
                        </h6>
                        <div class="row g-2">
                            @if($animal->size)
                            <div class="col-6 small"><strong>Size:</strong> {{ $animal->size }}</div>
                            @endif
                            @if($animal->body_color)
                            <div class="col-6 small"><strong>Color:</strong> {{ $animal->body_color }}</div>
                            @endif
                            @if($animal->health_condition)
                            <div class="col-12 small"><strong>Health:</strong> <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $animal->health_condition }}</span></div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Contact Buttons -->
                    <div class="d-grid gap-2">
                        <a href="tel:{{ $animal->phone }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-telephone-fill me-2"></i>Call: {{ $animal->phone }}
                        </a>
                        @if($animal->whatsapp)
                        <a href="{{ $animal->whatsapp_url }}" target="_blank" class="btn btn-whatsapp btn-lg">
                            <i class="bi bi-whatsapp me-2"></i>WhatsApp Now
                        </a>
                        @endif
                    </div>

                    <!-- Report -->
                    <div class="mt-3 text-center">
                        @auth
                        <button class="btn btn-link btn-sm text-danger" data-bs-toggle="modal" data-bs-target="#reportModal">
                            <i class="bi bi-flag"></i> Report this listing
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-link btn-sm text-muted">Login to report</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($animal->description)
    <div class="card mt-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">Description</h4>
            <p class="text-muted mb-0" style="white-space: pre-line;">{{ $animal->description }}</p>
        </div>
    </div>
    @endif

    <!-- Related Animals -->
    @if($related->count())
    <div class="mt-5">
        <h3 class="section-title mb-4">Similar Listings</h3>
        <div class="row g-4">
            @foreach($related as $rel)
            <div class="col-sm-6 col-lg-3">
                @include('partials.animal-card', ['animal' => $rel])
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Report Modal -->
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Report Listing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('animals.report', $animal) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <label class="form-label">Reason for reporting</label>
                    <textarea name="reason" class="form-control" rows="3" required placeholder="Describe the issue..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function switchImage(el, src) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}
</script>
@endpush
