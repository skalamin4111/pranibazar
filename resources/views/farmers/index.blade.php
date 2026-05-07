@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.dashboard')

@section('title', 'Manage Farmers/Sellers')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Manage Farmers/Sellers</h2>
        <a href="{{ route('farmers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Farmer/Seller
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Unique ID</th>
                            <th>Name</th>
                            <th>Mobile Number</th>
                            <th>Emergency Contact</th>
                            <th>Location (Union/Ward)</th>
                            <th>Animals</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($farmers as $farmer)
                        <tr>
                            <td class="ps-4 fw-semibold text-primary">{{ $farmer->unique_id }}</td>
                            <td>{{ $farmer->name }}</td>
                            <td>{{ $farmer->mobile_number }}</td>
                            <td>{{ $farmer->emergency_contact_number ?? 'N/A' }}</td>
                            <td>{{ $farmer->union_display }}, Ward: {{ $farmer->ward_number }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $farmer->animals_count }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('farmers.show', $farmer) }}" class="btn btn-sm btn-outline-secondary" title="View Animals">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('dashboard.animals.create', ['farmer_id' => $farmer->id]) }}" class="btn btn-sm btn-outline-success" title="Add Animal">
                                    <i class="bi bi-plus-circle"></i>
                                </a>
                                <a href="{{ route('farmers.edit', $farmer) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this Farmer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No Farmers/Sellers found. <a href="{{ route('farmers.create') }}">Add one now</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        {{ $farmers->links() }}
    </div>
</div>

@endsection

@push('scripts')
@if(session('success') && str_contains(session('success'), 'Unique ID is:'))
<!-- Success Popup specific to Farmer creation -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-success text-white border-0">
        <h5 class="modal-title" id="successModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Success!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <h4 class="mb-3 text-dark">Farmer/Seller Added</h4>
        <p class="mb-1 text-muted">The new farmer was registered successfully.</p>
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
