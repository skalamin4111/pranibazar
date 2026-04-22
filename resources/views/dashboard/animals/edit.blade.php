@extends('layouts.dashboard')
@section('title', 'Edit Listing')
@section('page-title', 'Edit Listing')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('dashboard.animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('dashboard.animals._form', ['animal' => $animal])

            <!-- Existing Images -->
            @if($animal->images->count())
            <hr>
            <h6 class="fw-bold mb-3">Current Images</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($animal->images as $img)
                <div class="position-relative">
                    <img src="{{ asset('storage/' . $img->image_path) }}" width="100" height="80" style="object-fit:cover;border-radius:8px;border:{{ $img->is_primary ? '2px solid var(--primary)' : '1px solid #dee2e6' }}">
                    @if($img->is_primary)
                    <span class="position-absolute top-0 start-0 badge bg-success" style="font-size:.6rem">Primary</span>
                    @endif
                    <form action="{{ route('dashboard.images.destroy', $img) }}" method="POST" onsubmit="return confirm('Remove this image?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 px-1" style="font-size:.7rem">✕</button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-2"></i>Update Listing
                </button>
                <a href="{{ route('dashboard.animals.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
