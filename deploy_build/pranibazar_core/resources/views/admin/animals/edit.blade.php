@extends('layouts.admin')
@section('title', 'Edit Listing')
@section('page-title', 'Edit Animal Listing')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.animals.show', $animal) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Details
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-9">
                            @include('dashboard.animals._form')
                        </div>
                        <div class="col-md-3 border-start">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Admin Status</h6>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Listing Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="pending" {{ old('status', $animal->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $animal->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status', $animal->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mt-5 p-3 bg-light rounded-3 small text-muted">
                                <i class="bi bi-info-circle me-1"></i> Administrators can edit any part of the listing including assessment data and prices.
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">Update Listing</button>
                        <a href="{{ route('admin.animals.show', $animal) }}" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
