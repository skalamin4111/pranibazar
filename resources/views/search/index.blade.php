@extends('layouts.app')
@section('title', 'Search Animals')

@section('content')
    <div class="container py-4">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">🔍 Filters</h5>
                        <form action="{{ route('search') }}" method="GET" id="filterForm">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Keyword</label>
                                <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}"
                                    placeholder="Search...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Category</label>
                                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                            {{ $cat->icon }} {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3" style="display:none;">
                                <div class="row g-2">
                                    <div class="col-7">
                                        <label class="form-label small fw-semibold">Union</label>
                                        <select name="union" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">All Unions</option>
                                            @foreach($unions as $u)
                                                <option value="{{ $u }}" {{ request('union') == $u ? 'selected' : '' }}>{{ $u }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-semibold">Ward</label>
                                        <select name="ward" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">All</option>
                                            @foreach($wards as $w)
                                                <option value="{{ $w }}" {{ request('ward') == $w ? 'selected' : '' }}>{{ $w }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Price Range (৳)</label>
                                <div class="row g-1">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control form-control-sm"
                                            placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control form-control-sm"
                                            placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Weight Range (kg)</label>
                                <div class="row g-1">
                                    <div class="col-6">
                                        <input type="number" name="min_weight" class="form-control form-control-sm"
                                            placeholder="Min" value="{{ request('min_weight') }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_weight" class="form-control form-control-sm"
                                            placeholder="Max" value="{{ request('max_weight') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Animal Size</label>
                                <select name="size" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Any Size</option>
                                    @foreach($sizes as $sz)
                                        <option value="{{ $sz }}" {{ request('size') == $sz ? 'selected' : '' }}>{{ $sz }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Health Condition</label>
                                <select name="health" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Any Condition</option>
                                    @foreach($healthConditions as $hc)
                                        <option value="{{ $hc }}" {{ request('health') == $hc ? 'selected' : '' }}>{{ $hc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Body Color</label>
                                <input type="text" name="color" class="form-control form-control-sm"
                                    placeholder="e.g. Red, Black" value="{{ request('color') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 mt-2">Apply Filters</button>
                            <a href="{{ route('search') }}" class="btn btn-outline-secondary btn-sm w-100 mt-1">Clear
                                All</a>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        {{ $animals->total() }} Animal{{ $animals->total() !== 1 ? 's' : '' }} Found
                        @if(request('q')) for "{{ request('q') }}" @endif
                    </h5>
                </div>

                @if($animals->count())
                    <div class="row g-3">
                        @foreach($animals as $animal)
                            <div class="col-sm-6 col-xl-4 fade-in">
                                @include('partials.animal-card', ['animal' => $animal])
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $animals->links() }}</div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-search display-3"></i>
                        <p class="mt-3">No animals found matching your search.<br>
                            <a href="{{ route('search') }}">Clear filters</a> and try again.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection