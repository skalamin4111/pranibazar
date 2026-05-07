@extends('layouts.admin')
@section('title', 'Manage Listings')
@section('page-title', 'Manage Animal Listings')

@section('content')
<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.animals.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
            <a href="{{ route('admin.animals.index', ['status'=>'pending']) }}" class="btn btn-sm {{ request('status')=='pending' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">Pending</a>
            <a href="{{ route('admin.animals.index', ['status'=>'approved']) }}" class="btn btn-sm {{ request('status')=='approved' ? 'btn-success' : 'btn-outline-secondary' }}">Approved</a>
            <a href="{{ route('admin.animals.index', ['status'=>'rejected']) }}" class="btn btn-sm {{ request('status')=='rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">Rejected</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Animal</th>
                        <th>Category</th>
                        <th>Seller</th>
                        <th>Officer</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($animals as $animal)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($animal->primaryImage)
                                <img src="{{ asset('storage/'.$animal->primaryImage->image_path) }}" width="48" height="40" style="object-fit:cover;border-radius:6px">
                                @endif
                                <div>
                                    <a href="{{ route('admin.animals.show', $animal) }}" class="fw-semibold small text-decoration-none text-dark">{{ Str::limit($animal->title, 35) }}</a>
                                    <div class="text-muted" style="font-size: .7rem">{{ $animal->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $animal->category->icon ?? '' }} {{ $animal->category->name }}</td>
                        <td>
                            <div>{{ $animal->user->name }}</div>
                            <small class="text-muted">{{ $animal->user->phone }}</small>
                        </td>
                        <td>
                            @if($animal->user->isSurveyOfficer())
                            <span class="badge bg-info-subtle text-info border border-info-subtle">
                                <i class="bi bi-shield-check"></i> {{ $animal->user->name }}
                            </span>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>{{ $animal->location ? $animal->location->union_name . ' (W-' . $animal->location->ward . ')' : '—' }}</td>
                        <td class="fw-semibold text-success">৳{{ number_format((float)$animal->price) }}</td>
                        <td><span class="status-badge {{ $animal->status }}">{{ ucfirst($animal->status) }}</span></td>
                        <td><small class="text-muted">{{ $animal->created_at->format('d M') }}</small></td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($animal->status !== 'approved')
                                <form action="{{ route('admin.animals.approve', $animal) }}" method="POST">
                                    @csrf <button class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                </form>
                                @endif
                                <a href="{{ route('admin.animals.edit', $animal) }}" class="btn btn-sm btn-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if($animal->status !== 'rejected')
                                <form action="{{ route('admin.animals.reject', $animal) }}" method="POST">
                                    @csrf <button class="btn btn-sm btn-warning" title="Reject"><i class="bi bi-x-lg"></i></button>
                                </form>
                                @endif
                                <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" onsubmit="return confirm('Delete permanently?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No listings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $animals->appends(request()->query())->links() }}</div>
    </div>
</div>
@endsection
