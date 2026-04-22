@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-4">
    @php
    $adminStats = [
        ['label'=>'Total Users','value'=>$stats['users'],'icon'=>'people-fill','class'=>'bg-primary'],
        ['label'=>'Total Listings','value'=>$stats['total_animals'],'icon'=>'card-list','class'=>'bg-info'],
        ['label'=>'Pending Approval','value'=>$stats['pending'],'icon'=>'hourglass-split','class'=>'bg-warning'],
        ['label'=>'Approved','value'=>$stats['approved'],'icon'=>'check-circle-fill','class'=>'bg-success'],
        ['label'=>'Rejected','value'=>$stats['rejected'],'icon'=>'x-circle-fill','class'=>'bg-danger'],
        ['label'=>'Open Reports','value'=>$stats['reports'],'icon'=>'flag-fill','class'=>'bg-secondary'],
    ];
    @endphp

    @foreach($adminStats as $s)
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card {{ $s['class'] }} d-flex align-items-center gap-3">
            <i class="bi bi-{{ $s['icon'] }} fs-2 opacity-80"></i>
            <div>
                <div class="fs-2 fw-bold">{{ $s['value'] }}</div>
                <div class="small opacity-90">{{ $s['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 fw-bold">
                ⏳ Pending Listings — Quick Review
            </div>
            <div class="card-body p-0">
                @php $pending = $recentAnimals->where('status','pending'); @endphp
                @if($pending->count())
                <div class="list-group list-group-flush">
                    @foreach($pending->take(5) as $a)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ Str::limit($a->title,40) }}</div>
                            <small class="text-muted">{{ $a->user->name }} · {{ $a->category->name }}</small>
                        </div>
                        <div class="d-flex gap-1">
                            <form action="{{ route('admin.animals.approve', $a) }}" method="POST">
                                @csrf <button class="btn btn-sm btn-success" title="Approve">✓</button>
                            </form>
                            <form action="{{ route('admin.animals.reject', $a) }}" method="POST">
                                @csrf <button class="btn btn-sm btn-danger" title="Reject">✗</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="p-2 text-center">
                    <a href="{{ route('admin.animals.index', ['status'=>'pending']) }}" class="btn btn-sm btn-outline-primary">View All Pending</a>
                </div>
                @else
                <div class="text-center py-4 text-muted"><i class="bi bi-check-all fs-2"></i><p>All caught up!</p></div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 fw-bold">
                👥 Recent Users
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentUsers as $u)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $u->name }}</div>
                            <small class="text-muted">{{ $u->email }} · {{ $u->created_at->diffForHumans() }}</small>
                        </div>
                        @if(!$u->is_active)
                        <span class="badge bg-danger">Banned</span>
                        @else
                        <span class="badge bg-success">Active</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
