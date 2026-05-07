@extends('layouts.app')
@section('title', $category->name . ' Animals')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title mb-0">{{ $category->icon }} {{ $category->name }} Listings</h2>
            <p class="text-muted mt-2">{{ $animals->total() }} listing{{ $animals->total() !== 1 ? 's' : '' }} available</p>
        </div>
        <a href="{{ route('search') }}" class="btn btn-outline-primary btn-sm">All Animals</a>
    </div>

    <!-- Category pills -->
    <div class="d-flex gap-2 flex-wrap mb-4">
        @foreach($categories as $cat)
        <a href="{{ route('category.show', $cat) }}"
           class="category-pill {{ $cat->id === $category->id ? 'active' : '' }}">
            {{ $cat->icon }} {{ $cat->name }}
        </a>
        @endforeach
    </div>

    @if($animals->count())
    <div class="row g-4">
        @foreach($animals as $animal)
        <div class="col-sm-6 col-lg-4 col-xl-3 fade-in">
            @include('partials.animal-card', ['animal' => $animal])
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $animals->links() }}</div>
    @else
    <div class="text-center py-5 text-muted">
        <div style="font-size:5rem">{{ $category->icon }}</div>
        <p class="mt-3">No {{ $category->name }} listings yet.<br>
        <a href="{{ route('dashboard.animals.create') }}" class="btn btn-primary mt-2">Post First Listing</a></p>
    </div>
    @endif
</div>
@endsection
