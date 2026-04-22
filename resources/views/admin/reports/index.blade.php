@extends('layouts.admin')
@section('title', 'Reports')
@section('page-title', 'Manage Reports')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Reporter</th>
                    <th>Listing</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr>
                    <td>{{ $report->user?->name ?? 'Guest' }}</td>
                    <td>
                        <a href="{{ route('animals.show', $report->animal) }}" target="_blank" class="text-decoration-none small fw-semibold">
                            {{ Str::limit($report->animal->title, 30) }} <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </td>
                    <td class="text-muted small">{{ Str::limit($report->reason, 60) }}</td>
                    <td>
                        <span class="badge {{ $report->status === 'pending' ? 'bg-warning text-dark' : ($report->status === 'reviewed' ? 'bg-success' : 'bg-secondary') }}">
                            {{ ucfirst($report->status) }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $report->created_at->format('d M Y') }}</td>
                    <td>
                        @if($report->status === 'pending')
                        <form action="{{ route('admin.reports.review', $report) }}" method="POST" class="d-inline">
                            @csrf <button class="btn btn-sm btn-success">Reviewed</button>
                        </form>
                        <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST" class="d-inline">
                            @csrf <button class="btn btn-sm btn-outline-secondary">Dismiss</button>
                        </form>
                        @else
                        <span class="text-muted small">Handled</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-shield-check display-4"></i><p>No reports.</p></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
