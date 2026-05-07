@extends('layouts.dashboard')
@section('title', auth()->user()->isPrivileged() ? 'All Listings' : 'My Listings')
@section('page-title', auth()->user()->isPrivileged() ? 'Animal Listings' : 'My Animal Listings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">{{ auth()->user()->isPrivileged() ? 'All' : 'My' }} Listings ({{ $animals->total() }})</h5>
    <a href="{{ route('dashboard.animals.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Post New Animal
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($animals->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Title</th>
                        @if(auth()->user()->isPrivileged())
                        <th>Owner</th>
                        @endif
                        <th>Category</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($animals as $animal)
                    <tr>
                        <td>
                            @if($animal->primaryImage)
                            <img src="{{ asset('storage/' . $animal->primaryImage->image_path) }}" width="60" height="50" style="object-fit:cover;border-radius:8px">
                            @else
                            <span style="font-size:2rem">{{ $animal->category->icon ?? '🐄' }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ Str::limit($animal->title, 40) }}</div>
                            <small class="text-muted">{{ $animal->created_at->format('d M Y') }}</small>
                        </td>
                        @if(auth()->user()->isPrivileged())
                        <td>
                            <div class="small">{{ $animal->user->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem">{{ $animal->user->phone }}</div>
                        </td>
                        @endif
                        <td>{{ $animal->category->name }}</td>
                        <td>{{ $animal->location ? $animal->location->union_name . ' (W-' . $animal->location->ward . ')' : '—' }}</td>
                        <td class="fw-bold text-success">৳{{ number_format((float)$animal->price) }}</td>
                        <td><i class="bi bi-eye"></i> {{ $animal->views }}</td>
                        <td><span class="status-badge {{ $animal->status }}">{{ ucfirst($animal->status) }}</span></td>
                        <td>
                            @can('view', $animal)
                            <a href="{{ route('animals.show', $animal) }}" class="btn btn-sm btn-outline-success me-1" title="View"><i class="bi bi-eye"></i></a>
                            @endcan
                            
                            @can('update', $animal)
                            <a href="{{ route('dashboard.animals.edit', $animal) }}" class="btn btn-sm btn-outline-secondary me-1" title="Edit"><i class="bi bi-pencil"></i></a>
                            @endcan

                            @can('delete', $animal)
                            <form action="{{ route('dashboard.animals.destroy', $animal) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this listing?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $animals->links() }}</div>
        @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox display-3"></i>
            <p class="mt-3">No listings found. <a href="{{ route('dashboard.animals.create') }}">Post your first animal</a></p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if(session('success') && str_contains(session('success'), 'Unique ID is:'))
<!-- Success Popup specific to Animal creation -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-success text-white border-0">
        <h5 class="modal-title" id="successModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Success!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <h4 class="mb-3 text-dark">Animal Added</h4>
        <p class="mb-1 text-muted">The new animal was registered successfully.</p>
        <div class="p-3 bg-light rounded mt-3 d-inline-block">
            <span class="d-block text-secondary small mb-1">Assigned Unique ID</span>
            <span class="fs-3 fw-bold text-success">{{ explode('Unique ID is: ', session('success'))[1] ?? '' }}</span>
        </div>
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
    });
</script>
@endif
@endpush
