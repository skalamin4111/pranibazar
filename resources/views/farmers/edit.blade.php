@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.dashboard')

@section('title', 'Edit Farmer/Seller')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Edit Farmer/Seller</h2>
                <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('farmers.update', $farmer) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="alert alert-info mb-4 border-0 d-flex align-items-center">
                            <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                            <div>
                                <h6 class="alert-heading mb-1 fw-bold">Unique ID: {{ $farmer->unique_id }}</h6>
                                <p class="mb-0 small">Location details (Union/Ward) cannot be changed once assigned.</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Location Details</h5>
                            <label for="transport_facility" class="form-label fw-medium">Poribohon Babostha</label>
                            <select class="form-select @error('transport_facility') is-invalid @enderror" id="transport_facility" name="transport_facility">
                                <option value="">Select transport option</option>
                                @foreach($transportOptions as $value => $label)
                                    <option value="{{ $value }}" {{ old('transport_facility', $farmer->transport_facility) === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('transport_facility')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="mt-3">
                                <label for="transport_distance_feet" class="form-label fw-medium">Main rasta theke kotodur (feet)</label>
                                <input type="number" min="0" step="1" class="form-control @error('transport_distance_feet') is-invalid @enderror" id="transport_distance_feet" name="transport_distance_feet" value="{{ old('transport_distance_feet', $farmer->transport_distance_feet) }}" placeholder="e.g. 500">
                                @error('transport_distance_feet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-3">
                                <label for="qurbani_animal_raising_years" class="form-label fw-medium">Krisok koto bochor theke qurbanir posu palon kore</label>
                                <select class="form-select @error('qurbani_animal_raising_years') is-invalid @enderror" id="qurbani_animal_raising_years" name="qurbani_animal_raising_years">
                                    <option value="">Select years</option>
                                    @for($year = 1; $year <= 10; $year++)
                                        <option value="{{ $year }}" {{ (string) old('qurbani_animal_raising_years', $farmer->qurbani_animal_raising_years) === (string) $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                                @error('qurbani_animal_raising_years')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Contact Information</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="mobile_number" class="form-label fw-medium">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', $farmer->mobile_number) }}" required>
                                    @error('mobile_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_number" class="form-label fw-medium">Emergency Contact</label>
                                    <input type="text" class="form-control @error('emergency_contact_number') is-invalid @enderror" id="emergency_contact_number" name="emergency_contact_number" value="{{ old('emergency_contact_number', $farmer->emergency_contact_number) }}">
                                    @error('emergency_contact_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Personal Information</h5>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $farmer->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label fw-medium">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $farmer->address) }}">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fathers_name" class="form-label fw-medium">Father's Name</label>
                                    <input type="text" class="form-control @error('fathers_name') is-invalid @enderror" id="fathers_name" name="fathers_name" value="{{ old('fathers_name', $farmer->fathers_name) }}">
                                    @error('fathers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="mothers_name" class="form-label fw-medium">Mother's Name</label>
                                    <input type="text" class="form-control @error('mothers_name') is-invalid @enderror" id="mothers_name" name="mothers_name" value="{{ old('mothers_name', $farmer->mothers_name) }}">
                                    @error('mothers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                Update Farmer/Seller
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
