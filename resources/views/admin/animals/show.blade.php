@extends('layouts.admin')
@section('title', 'Listing Details')
@section('page-title', 'Animal Listing Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.animals.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Listings
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Main Details -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 border border-success-subtle">{{ $animal->category->name }}</span>
                        <h2 class="h3 fw-bold mb-1">{{ $animal->title }}</h2>
                        <p class="text-muted small"><i class="bi bi-calendar3"></i> Posted on {{ $animal->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="text-end">
                        <div class="h3 fw-bold text-success mb-2">৳{{ number_format((float)$animal->price) }}</div>
                        <span class="status-badge {{ $animal->status }} fs-6">{{ ucfirst($animal->status) }}</span>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Breed</label>
                            <span class="fw-bold">{{ $animal->breed ?: 'Not specified' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Age</label>
                            <span class="fw-bold">{{ $animal->age ?: '—' }} {{ ucfirst($animal->age_unit) }}{{ $animal->age > 1 ? 's' : '' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Weight</label>
                            <span class="fw-bold">{{ $animal->weight_kg ? $animal->weight_kg . ' kg' : 'Not specified' }}</span>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Description</h5>
                <div class="text-muted" style="white-space: pre-line; line-height: 1.6;">
                    {{ $animal->description ?: 'No description provided.' }}
                </div>
            </div>
        </div>

        <!-- Assessment -->
        <div class="card mb-4 border-info shadow-sm bg-info-subtle bg-opacity-10">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-info-emphasis"><i class="bi bi-shield-check"></i> Officer Assessment Data</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-semibold d-block">Size</label>
                        <span class="fw-bold">{{ $animal->size ?: '—' }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-semibold d-block">Body Color</label>
                        <span class="fw-bold">{{ $animal->body_color ?: '—' }}</span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-semibold d-block">Health Condition</label>
                        <span class="badge bg-success text-white">{{ $animal->health_condition ?: 'Medium' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photo Gallery -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Photo Gallery ({{ $animal->images->count() }})</h5>
                <div class="row g-2">
                    @foreach($animal->images as $img)
                    <div class="col-md-4 col-6">
                        <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid rounded-3 border" style="height: 160px; width: 100%; object-fit: cover;">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Actions Card -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3 fw-bold">Management Actions</div>
            <div class="card-body p-4">
                <div class="d-grid gap-2">
                    @if($animal->status !== 'approved')
                    <form action="{{ route('admin.animals.approve', $animal) }}" method="POST">
                        @csrf <button class="btn btn-success w-100 py-2"><i class="bi bi-check-circle me-1"></i> Approve Listing</button>
                    </form>
                    @endif

                    @if($animal->status !== 'rejected')
                    <form action="{{ route('admin.animals.reject', $animal) }}" method="POST">
                        @csrf <button class="btn btn-warning w-100 py-2"><i class="bi bi-x-circle me-1"></i> Reject Listing</button>
                    </form>
                    @endif

                    <a href="{{ route('admin.animals.edit', $animal) }}" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-pencil-square me-1"></i> Edit Listing
                    </a>

                    <hr>

                    <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" onsubmit="return confirm('Delete this listing permanently?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger w-100 py-2"><i class="bi bi-trash me-1"></i> Delete Listing</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Seller Info -->
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-header bg-transparent border-bottom py-3 fw-bold">Seller Information</div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.2rem;">
                        {{ substr($animal->user->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $animal->user->name }}</div>
                        <div class="text-muted small">Registered: {{ $animal->user->created_at->format('M Y') }}</div>
                        @if($animal->user->isSurveyOfficer())
                        <div class="badge bg-info text-white mt-1"><i class="bi bi-shield-check"></i> Survey Officer</div>
                        @endif
                    </div>
                </div>
                <div class="mb-2">
                    <label class="text-muted small text-uppercase d-block">Phone</label>
                    <div class="fw-semibold">{{ $animal->phone }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small text-uppercase d-block">Location</label>
                    <div class="fw-semibold">{{ $animal->location?->union_name }}, Ward {{ $animal->location?->ward }}</div>
                </div>
                <a href="{{ route('animals.show', $animal) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Public Listing
                </a>
            </div>
        </div>

        <!-- Reports -->
        @if($animal->reports->count())
        <div class="card mt-4 border-danger shadow-sm">
            <div class="card-header bg-danger text-white py-2 fw-bold small">Reports ({{ $animal->reports->count() }})</div>
            <div class="list-group list-group-flush small">
                @foreach($animal->reports as $report)
                <div class="list-group-item">
                    <div class="fw-bold">{{ $report->user->name ?? 'Anonymous' }}</div>
                    <p class="mb-1 text-muted">{{ $report->reason }}</p>
                    <div class="text-end" style="font-size: .7rem">{{ $report->created_at->diffForHumans() }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
