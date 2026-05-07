@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.dashboard')

@section('title', $farmer->name . ' Animals')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ $farmer->name }}</h2>
            <div class="text-muted">
                ID: <span class="fw-semibold">{{ $farmer->unique_id }}</span>
                <span class="mx-2">|</span>
                {{ $farmer->mobile_number }}
                <span class="mx-2">|</span>
                {{ $farmer->union_display }}, Ward: {{ $farmer->ward_number }}
                @if($farmer->transport_display)
                <span class="mx-2">|</span>
                {{ $farmer->transport_display }}
                @endif
                @if($farmer->qurbani_animal_raising_years)
                <span class="mx-2">|</span>
                Qurbani posu palon: {{ $farmer->qurbani_animal_raising_years }} years
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.animals.create', ['farmer_id' => $farmer->id]) }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Animal
            </a>
            <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Posted Animals ({{ $animals->total() }})</h5>
        </div>
        <div class="card-body p-0">
            @if($animals->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Photo</th>
                            <th>Animal ID</th>
                            @if(auth()->user()->isAdmin())
                            <th>Survey Officer</th>
                            @endif
                            <th>Category</th>
                            <th>Price</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($animals as $animal)
                        <tr>
                            <td class="ps-4">
                                @if($animal->primaryImage)
                                <img src="{{ asset('storage/' . $animal->primaryImage->image_path) }}" width="60" height="50" style="object-fit:cover;border-radius:8px">
                                @else
                                <span style="font-size:2rem">{{ $animal->category->icon ?? '🐄' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-primary">{{ $animal->unique_id ?: 'N/A' }}</div>
                                <small class="text-muted">{{ $animal->created_at->format('d M Y') }}</small>
                            </td>
                            @if(auth()->user()->isAdmin())
                            <td>
                                <div class="small fw-semibold">{{ $animal->user->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem">{{ $animal->user->phone }}</div>
                            </td>
                            @endif
                            <td>{{ $animal->category->name }}</td>
                            <td class="fw-bold text-success">৳{{ number_format((float) $animal->price) }}</td>
                            <td><i class="bi bi-eye"></i> {{ $animal->views }}</td>
                            <td><span class="status-badge {{ $animal->status }}">{{ ucfirst($animal->status) }}</span></td>
                            <td class="text-end pe-4">
                                @can('view', $animal)
                                <a href="{{ route('animals.show', $animal) }}" class="btn btn-sm btn-outline-success" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @endcan
                                @can('update', $animal)
                                <a href="{{ route('dashboard.animals.edit', $animal) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox display-3"></i>
                <p class="mt-3 mb-0">No animals posted for this farmer yet.</p>
            </div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        {{ $animals->links() }}
    </div>
</div>
@endsection
