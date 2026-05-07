@extends('layouts.admin')
@section('title', 'Manage Survey Officers')
@section('page-title', 'Manage Survey Officers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Total Officers: {{ $officers->total() }}</h5>
    <a href="{{ route('admin.survey_officers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Survey Officer
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Listings</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($officers as $officer)
                    <tr>
                        <td class="text-muted small">{{ $officer->id }}</td>
                        <td class="fw-semibold">{{ $officer->name }}</td>
                        <td class="text-muted small">{{ $officer->email }}</td>
                        <td class="text-muted small">{{ $officer->phone }}</td>
                        <td>{{ $officer->animals_count }}</td>
                        <td>
                            <span class="badge {{ $officer->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $officer->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $officer->created_at->format('d M Y') }}</td>
                        <td>
                            @if($officer->is_active)
                            <form action="{{ route('admin.survey_officers.ban', $officer) }}" method="POST" class="d-inline" onsubmit="return confirm('Suspend this officer?')">
                                @csrf <button class="btn btn-sm btn-warning" title="Suspend"><i class="bi bi-pause-circle"></i></button>
                            </form>
                            @else
                            <form action="{{ route('admin.survey_officers.unban', $officer) }}" method="POST" class="d-inline">
                                @csrf <button class="btn btn-sm btn-success" title="Restore"><i class="bi bi-play-circle"></i></button>
                            </form>
                            @endif
                            <form action="{{ route('admin.survey_officers.destroy', $officer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete permanently? All their listings will be removed.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No Survey Officers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $officers->links() }}</div>
    </div>
</div>
@endsection
