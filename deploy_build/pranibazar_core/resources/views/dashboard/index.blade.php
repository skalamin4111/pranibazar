@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stats -->
    @php
    $statCards = [
        ['label'=>'Total Listings','value'=>$stats['total'],'icon'=>'card-list','bg'=>'primary'],
        ['label'=>'Approved','value'=>$stats['approved'],'icon'=>'check-circle-fill','bg'=>'success'],
        ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'clock-fill','bg'=>'warning'],
        ['label'=>'Views','value'=>$stats['views'],'icon'=>'eye-fill','bg'=>'info'],
    ];
    @endphp
    @foreach($statCards as $s)
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-{{ $s['bg'] }} d-flex align-items-center gap-3">
            <i class="bi bi-{{ $s['icon'] }} fs-2 opacity-75"></i>
            <div>
                <div class="fs-3 fw-bold">{{ $s['value'] }}</div>
                <div class="small opacity-90">{{ $s['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Recent Listings -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Recent Listings</h6>
        <a href="{{ route('dashboard.animals.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Post Animal
        </a>
    </div>
    <div class="card-body p-0">
        @if($recentListings->count())
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentListings as $animal)
                    <tr>
                        <td>
                            @if($animal->primaryImage)
                            <img src="{{ asset('storage/' . $animal->primaryImage->image_path) }}" width="50" height="40" style="object-fit:cover;border-radius:6px">
                            @else
                            <span style="font-size:1.8rem">{{ $animal->category->icon ?? '🐄' }}</span>
                            @endif
                        </td>
                        <td class="fw-semibold align-middle">{{ Str::limit($animal->title, 35) }}</td>
                        <td class="align-middle text-muted">{{ $animal->category->name }}</td>
                        <td class="align-middle fw-semibold text-success">৳{{ number_format((float)$animal->price) }}</td>
                        <td class="align-middle"><span class="status-badge {{ $animal->status }}">{{ ucfirst($animal->status) }}</span></td>
                        <td class="align-middle">
                            <a href="{{ route('dashboard.animals.edit', $animal) }}" class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('dashboard.animals.destroy', $animal) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this listing?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox display-4"></i>
            <p class="mt-2">No listings yet. <a href="{{ route('dashboard.animals.create') }}">Post your first animal!</a></p>
        </div>
        @endif
    </div>
</div>
@endsection
