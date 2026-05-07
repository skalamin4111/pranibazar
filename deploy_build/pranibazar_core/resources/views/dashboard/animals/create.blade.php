@extends('layouts.dashboard')
@section('title', 'Post New Animal')
@section('page-title', 'Post New Animal Listing')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('dashboard.animals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.animals._form', ['animal' => null])
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send-fill me-2"></i>Submit for Approval
                </button>
                <a href="{{ route('dashboard.animals.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
