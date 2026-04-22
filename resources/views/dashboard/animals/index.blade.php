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
