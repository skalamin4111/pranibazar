@extends('layouts.admin')
@section('title', 'Manage Users')
@section('page-title', 'Manage Users')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email or phone..." value="{{ request('search') }}" style="max-width:350px">
            <button class="btn btn-primary btn-sm">Search</button>
            @if(request('search')) <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a> @endif
        </form>
    </div>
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
                        <th>Role</th>
                        <th>Listings</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="text-muted small">{{ $user->id }}</td>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td class="text-muted small">{{ $user->email }}</td>
                        <td class="text-muted small">{{ $user->phone ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $user->isAdmin() ? 'bg-purple text-white' : 'bg-light text-dark' }}" style="{{ $user->isAdmin() ? 'background:#7c3aed!important' : '' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->animals_count }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $user->is_active ? 'Active' : 'Banned' }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            @if(!$user->isAdmin())
                            @if($user->is_active)
                            <form action="{{ route('admin.users.ban', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Ban this user?')">
                                @csrf <button class="btn btn-sm btn-warning" title="Ban"><i class="bi bi-slash-circle"></i></button>
                            </form>
                            @else
                            <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="d-inline">
                                @csrf <button class="btn btn-sm btn-success" title="Unban"><i class="bi bi-check-circle"></i></button>
                            </form>
                            @endif
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete user permanently? This will remove all their listings too.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-5 text-muted">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $users->appends(request()->query())->links() }}</div>
    </div>
</div>
@endsection
