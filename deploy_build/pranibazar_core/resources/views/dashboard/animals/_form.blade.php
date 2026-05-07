{{-- Shared form partial for create and edit --}}
<div class="row g-3">
    <!-- Title -->
    <div class="col-12">
        <label class="form-label fw-semibold">Animal Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $animal?->title) }}" required placeholder="e.g. Big Holstein Cow – 12 Teeth">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Category -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select category</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $animal?->category_id) == $cat->id ? 'selected' : '' }}>
                {{ $cat->icon }} {{ $cat->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Location -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Location <span class="text-danger">*</span></label>
        <select name="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
            <option value="">Select location</option>
            @php $unions = $locations->groupBy('union_name'); @endphp
            @foreach($unions as $union => $locs)
            <optgroup label="🏘️ {{ $union }} Union">
                @foreach($locs as $loc)
                <option value="{{ $loc->id }}" {{ old('location_id', $animal?->location_id) == $loc->id ? 'selected' : '' }}>
                    Ward {{ $loc->ward }}, {{ $loc->union_name }}
                </option>
                @endforeach
            </optgroup>
            @endforeach
        </select>
        @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Breed -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Breed</label>
        <input type="text" name="breed" class="form-control" value="{{ old('breed', $animal?->breed) }}" placeholder="e.g. Holstein, Shahabadi">
    </div>

    <!-- Price -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Price (৳) <span class="text-danger">*</span></label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $animal?->price) }}" required min="0" step="500" placeholder="e.g. 80000">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Age -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Age (Years)</label>
        <input type="number" name="age_years" class="form-control" min="0" max="50"
               value="{{ old('age_years', $animal?->age_years) }}" placeholder="0">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Age (Months)</label>
        <input type="number" name="age_months" class="form-control" min="0" max="11"
               value="{{ old('age_months', $animal?->age_months) }}" placeholder="0">
    </div>

    <!-- Weight -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Weight (kg)</label>
        <input type="number" name="weight_kg" class="form-control" step="0.5" min="0"
               value="{{ old('weight_kg', $animal?->weight_kg) }}" placeholder="e.g. 250">
    </div>

    <!-- Phone -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Contact Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $animal?->phone ?? auth()->user()->phone) }}" required placeholder="01XXXXXXXXX">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- WhatsApp -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">WhatsApp Number</label>
        <input type="text" name="whatsapp" class="form-control"
               value="{{ old('whatsapp', $animal?->whatsapp) }}" placeholder="01XXXXXXXXX (optional)">
    </div>

    <!-- Description -->
    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Describe the animal – health, behavior, farm, etc.">{{ old('description', $animal?->description) }}</textarea>
    </div>

    @if(auth()->user()->isPrivileged())
    <div class="col-12 mt-4">
        <div class="p-3 bg-light border rounded">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-primary"></i> Field Officer Assessment</h6>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Assign to Farmer/Seller</label>
                    <select name="farmer_id" class="form-select @error('farmer_id') is-invalid @enderror">
                        <option value="">-- None (Personal Listing) --</option>
                        @isset($farmers)
                            @foreach($farmers as $f)
                                <option value="{{ $f->id }}" {{ old('farmer_id', $animal?->farmer_id ?? ($selectedFarmerId ?? '')) == $f->id ? 'selected' : '' }}>
                                    {{ $f->unique_id }} - {{ $f->name }} ({{ $f->mobile_number }})
                                </option>
                            @endforeach
                        @endisset
                    </select>
                    @error('farmer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Animal Size</label>
                    <select name="size" class="form-select">
                        <option value="">Select size</option>
                        <option value="Small" {{ old('size', $animal?->size) == 'Small' ? 'selected' : '' }}>Small</option>
                        <option value="Medium" {{ old('size', $animal?->size) == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Large" {{ old('size', $animal?->size) == 'Large' ? 'selected' : '' }}>Large</option>
                        <option value="Extra Large" {{ old('size', $animal?->size) == 'Extra Large' ? 'selected' : '' }}>Extra Large</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Body Color</label>
                    <input type="text" name="body_color" class="form-control" value="{{ old('body_color', $animal?->body_color) }}" placeholder="e.g. Reddish Brown">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Health Condition</label>
                    <select name="health_condition" class="form-select">
                        <option value="">Select condition</option>
                        <option value="Excellent" {{ old('health_condition', $animal?->health_condition) == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                        <option value="Good" {{ old('health_condition', $animal?->health_condition) == 'Good' ? 'selected' : '' }}>Good</option>
                        <option value="Fair" {{ old('health_condition', $animal?->health_condition) == 'Fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
            </div>
            <div class="form-text mt-2 text-primary">Note: Animals posted by Field Officers or Admins are auto-approved.</div>
        </div>
    </div>
    @endif

    <!-- Images -->
    <div class="col-12">
        <label class="form-label fw-semibold">
            Photos {{ $animal ? '(Add more)' : '(Required – up to 8)' }}
            <span class="text-danger">{{ $animal ? '' : '*' }}</span>
        </label>
        <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror"
               multiple accept="image/jpeg,image/jpg,image/png,image/webp"
               {{ $animal ? '' : 'required' }}>
        <div class="form-text">JPG, PNG or WebP. Max 5MB each. First image becomes the cover.</div>
        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @error('images.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
</div>
